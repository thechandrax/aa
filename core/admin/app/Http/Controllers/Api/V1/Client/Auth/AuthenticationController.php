<?php

namespace App\Http\Controllers\Api\V1\Client\Auth;

use App\Enums\KycStatusEnum;
use App\Enums\NotificationType;
use App\Enums\NotifyEventType;
use App\Events\LoginEvent;
use App\Events\NotificationEvent;
use App\Exceptions\CustomWebException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\StoreUserRequest;
use App\Http\Requests\Api\Auth\UpdateUserRequest;
use App\Http\Requests\Api\Auth\UserKycRequest;
use App\Models\Admin;
use App\Models\KycForm;
use App\Models\KycSubmissionForm;
use App\Models\User;
use App\Notifications\UserAutoNotification;
use App\Services\Bonus\ReferralBonus;
use App\Traits\EmailAndPhoneOTPVerification;
use App\Traits\Formatter;
use App\Traits\MediaUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Laravel\Socialite\Facades\Socialite;

class AuthenticationController extends Controller
{
    use EmailAndPhoneOTPVerification, Formatter, MediaUploader;

    /**
     * @OA\Post(
     *     path="/api/v1/auth/sign-up",
     *     tags={"Authentication"},
     *     summary="Register a new" ,
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *             required={"first_name", "phone", "password", "password_confirmation"},
     *
     *             @OA\Property(property="first_name", type="string", maxLength=199, example="John"),
     *             @OA\Property(property="last_name", type="string", maxLength=199, example="Doe"),
     *             @OA\Property(property="phone", type="string", example="+1234567890"),
     *             @OA\Property(property="email", type="string", format="email", example="john.doe@example.com"),
     *             @OA\Property(property="password", type="string", format="password", example="password"),
     *             @OA\Property(property="password_confirmation", type="string", format="password", example="password")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful registration",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="token", type="string", example="eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Not Found",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="route not found")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="The given data was invalid."),
     *             @OA\Property(
     *                 property="errors",
     *                 type="object",
     *
     *                 @OA\AdditionalProperties(
     *
     *                     @OA\Property(type="array", @OA\Items(type="string"))
     *                 )
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=500,
     *         description="Internal Server Error",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="Something went wrong.")
     *         )
     *     )
     * )
     * )
     */
    public function register(StoreUserRequest $request, ReferralBonus $referralBonus)
    {

        try {
            DB::beginTransaction();
            /**
             * captcha verification
             */
            $this->captchaVerify($request);

            $user = User::create($request->validated());
            /**
             * check referer exists and give referral bonus
             */
            if ($request->referer) {
                $sponsor = User::where('username', $request->referer)->first();
                if (! $sponsor) {
                    return $this->withError('referer not found');
                }

                $referralBonus->giveReferralBonus($sponsor, $user);

                $user->referer_id = $sponsor->id;
                $user->save();
            }

            $token = $user->createToken(self::TOKEN_NAME)->plainTextToken;

            event(new LoginEvent($user));

            $this->sendEmailOtp($request);

            $admin = Admin::first();
            event(new NotificationEvent($admin, NotifyEventType::NEW_USER, 'New User', 'Registered new User'));

            $user->notify(new UserAutoNotification(
                $user,
                NotificationType::WELCOME_MESSAGE,
            ));

            DB::commit();

            return $this->withSuccess([
                'token' => $token,
                'user' => $user,
                'message' => __('user created successfully and verification email sent'),
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->withError($th->getMessage());
        }
    }

    /**
     * @OA\Post(
     *     path="/api/v1/auth/sign-in",
     *     tags={"Authentication"},
     *     summary="Sign with email and password",
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *             required={"username",  "password",},
     *
     *             @OA\Property(property="email", type="string", format="email", example="john.doe@example.com"),
     *             @OA\Property(property="password", type="string", format="password", example="password"),
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful registration",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="token", type="string", example="eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Not Found",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="not found")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="The given data was invalid."),
     *             @OA\Property(
     *                 property="errors",
     *                 type="object",
     *
     *                 @OA\AdditionalProperties(
     *
     *                     @OA\Property(type="array", @OA\Items(type="string"))
     *                 )
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=500,
     *         description="Internal Server Error",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="Something went wrong.")
     *         )
     *     )
     * )
     * )
     */
    public function login(Request $request)
    {

        $params = $request->validate([
            'username' => 'required|string',
            'password' => 'required',
        ]);
        /**
         * captcha verification
         */
        $this->captchaVerify($request);

        $filter_filed = filter_var($params['username'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $user = User::where($filter_filed, $params['username'])->first();

        if (! $user || ! Hash::check($params['password'], $user->password)) {
            throw ValidationException::withMessages(['username' => __('The provided credentials are incorrect.')]);
        }

        $this->checkUserIsBanned($user);

        if ($user->is_2fa_enabled) {
            $this->sendEmailOtp(request: new Request([
                'email' => $user->email,
            ]));

            return $this->withSuccess([
                'user' => $user,
            ]);
        }

        $token = $user->createToken(self::TOKEN_NAME)->plainTextToken;

        LoginEvent::dispatch($user);

        return $this->withSuccess([
            'token' => $token,
            'user' => $user->load('kyc'),
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/auth/login/{provider}",
     *     tags={"Authentication"},
     *     summary="Sign with google or facebook",
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful registration",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="integer", example=200),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="redirect_url", type="string", example="https://google.com")
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Not Found",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="not found")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=500,
     *         description="Internal Server Error",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="Something went wrong.")
     *         )
     *     )
     * )
     * )
     */
    public function redirectToProvider(Request $request, $provider)
    {
        $redirect_url = Socialite::driver($provider)->stateless()->redirect()->getTargetUrl();

        if ($request->has('referer')) {
            return $this->withSuccess(['redirect_url' => $redirect_url.'&referer='.$request->referer]);
        }

        return $this->withSuccess(['redirect_url' => $redirect_url]);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/auth/login/{provider}/callback",
     *     tags={"Authentication"},
     *     summary="get the token and user information",
     *
     *     @OA\Parameter(
     *         name="code",
     *         in="query",
     *         required=true,
     *         description="code",
     *
     *         @OA\Schema(type="string")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful registration",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="integer", example=200),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="token", type="string", example="eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."),
     *                 @OA\Property(property="user", type="object",
     *                     @OA\Property(property="id", type="integer", example=1),
     *                      @OA\Property(property="name", type="string", example="John"),
     *                      @OA\Property(property="email", type="string", format="email", example="john.doe@example.com"),
     *                      @OA\Property(property="phone", type="string", example="+1234567890"),
     *                      @OA\Property(property="avatar", type="string", example="https://example.com/john.jpg"),
     *                      @OA\Property(property="type", type="string", example="seller"),
     *                  )
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Not Found",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="not found")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=500,
     *         description="Internal Server Error",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="Something went wrong.")
     *         )
     *     )
     * )
     * )
     */
    public function handleProviderCallback(Request $request, $provider, ReferralBonus $referralBonus)
    {
        try {
            $user = Socialite::driver($provider)->stateless()->user();
        } catch (\Exception $exception) {
            return $this->withError($exception->getMessage());
        }

        try {
            DB::beginTransaction();
            $userCreated = User::firstOrCreate(
                [
                    'email' => $user->getEmail(),
                    'provider_id' => $user->getId(),
                ],
                [
                    'email_verified_at' => now(),
                    'first_name' => $user->getName(),
                    'avatar' => $user->getAvatar(),
                ]
            );

            $this->checkUserIsBanned($userCreated);

            if (! $userCreated->loginLogs()->count()) {

                /**
                 * check referer exists and give referral bonus
                 */
                if ($request->referer) {
                    $sponsor = User::where('username', $request->referer)->first();
                    if (! $sponsor) {
                        throw new CustomWebException(__('Referer not found'));
                    }

                    $referralBonus->giveReferralBonus($sponsor, $userCreated);

                    $userCreated->referer_id = $sponsor->id;
                    $userCreated->save();
                }
                $admin = Admin::first();
                event(new NotificationEvent($admin, NotifyEventType::NEW_USER, 'New User', 'Registered new User'));

                $userCreated->notify(new UserAutoNotification(
                    $userCreated,
                    NotificationType::WELCOME_MESSAGE,
                ));
            }

            event(new LoginEvent($userCreated));

            $token = $userCreated->createToken(self::TOKEN_NAME)->plainTextToken;

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->withError($th->getMessage());
        }

        return $this->withSuccess([
            'token' => $token,
            'user' => $userCreated->load('kyc'),
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/auth/logout",
     *     tags={"Authentication"},
     *     summary="logout" ,
     *     security={{"bearer": {}}},
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *             required={"username",  "password",},
     *
     *             @OA\Property(property="email", type="string", format="email", example="john.doe@example.com"),
     *             @OA\Property(property="password", type="string", format="password", example="password"),
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful registration",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="token", type="string", example="eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Not Found",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="not found")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="The given data was invalid."),
     *             @OA\Property(
     *                 property="errors",
     *                 type="object",
     *
     *                 @OA\AdditionalProperties(
     *
     *                     @OA\Property(type="array", @OA\Items(type="string"))
     *                 )
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=500,
     *         description="Internal Server Error",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="Something went wrong.")
     *         )
     *     )
     * )
     * )
     */
    public function logout(Request $request)
    {
        $request->user('client')->currentAccessToken()->delete();

        return $this->withSuccess('Logged out successfully');
    }

    /**
     * @OA\Get(
     *     path="/api/v1/auth/me",
     *     tags={"Authentication"},
     *     summary="get logged in user" ,
     *     security={{"bearer": {}}},
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful registration",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="token", type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                  @OA\Property(property="name", type="string", example="John"),
     *                  @OA\Property(property="email", type="string", format="email", example="john.doe@example.com"),
     *                  @OA\Property(property="phone", type="string", example="+1234567890"),
     *                  @OA\Property(property="image", type="string", example="https://example.com/john.jpg"),
     *                  @OA\Property(property="type", type="string", example="seller"),
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Not Found",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="not found")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="The given data was invalid."),
     *             @OA\Property(
     *                 property="errors",
     *                 type="object",
     *
     *                 @OA\AdditionalProperties(
     *
     *                     @OA\Property(type="array", @OA\Items(type="string"))
     *                 )
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=500,
     *         description="Internal Server Error",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="Something went wrong.")
     *         )
     *     )
     * )
     * )
     */
    public function me(Request $request)
    {
        /**
         * @var \App\Models\User $user
         */
        $user = $request->user('client');

        return $this->withSuccess($user->load('kyc'));
    }

    /**
     * @OA\post(
     *     path="/api/v1/auth/update-profile",
     *     tags={"Authentication"},
     *     summary="get logged in user" ,
     *     security={{"bearer": {}}},
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *             required={"first_name", "phone", "password", "password_confirmation"},
     *
     *             @OA\Property(property="first_name", type="string", maxLength=199, example="John"),
     *             @OA\Property(property="last_name", type="string", maxLength=199, example="Doe"),
     *             @OA\Property(property="phone", type="string", example="+1234567890"),
     *             @OA\Property(property="email", type="string", format="email", example="john.doe@example.com"),
     *             @OA\Property(property="password", type="string", format="password", example="password"),
     *             @OA\Property(property="password_confirmation", type="string", format="password", example="password")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful registration",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="token", type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                  @OA\Property(property="name", type="string", example="John"),
     *                  @OA\Property(property="email", type="string", format="email", example="john.doe@example.com"),
     *                  @OA\Property(property="phone", type="string", example="+1234567890"),
     *                  @OA\Property(property="image", type="string", example="https://example.com/john.jpg"),
     *                  @OA\Property(property="type", type="string", example="seller"),
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Not Found",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=404),
     *             @OA\Property(property="message", type="string", example="not found")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=422),
     *             @OA\Property(property="message", type="string", example="The given data was invalid."),
     *             @OA\Property(
     *                 property="errors",
     *                 type="object",
     *
     *                 @OA\AdditionalProperties(
     *
     *                     @OA\Property(type="array", @OA\Items(type="string"))
     *                 )
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=500,
     *         description="Internal Server Error",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=500),
     *             @OA\Property(property="message", type="string", example="Something went wrong.")
     *         )
     *     )
     * )
     * )
     */
    public function updateProfile(UpdateUserRequest $request)
    {
        /**
         * @var \App\Models\User $user
         */
        $user = $request->user('client');

        $user->update($request->validated());

        return $this->withSuccess($user);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/auth/send-otp",
     *     summary="Send OTP to Email or Phone",
     *     description="Sends an OTP to the user's email or phone based on the specified type.",
     *     tags={"Authentication"},
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *             required={"type"},
     *
     *             @OA\Property(
     *                 property="type",
     *                 type="string",
     *                 enum={"email", "phone"},
     *                 description="The type of OTP to send, either email or phone."
     *             ),
     *             @OA\Property(
     *                 property="email",
     *                 type="string",
     *                 format="email",
     *                 description="The email address to send the OTP to. Required if `type` is `email`."
     *             ),
     *             @OA\Property(
     *                 property="phone",
     *                 type="string",
     *                 description="The phone number to send the OTP to. Required if `type` is `phone`."
     *             ),
     *             example={"type": "email", "email": "user@example.com"}
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="OTP sent successfully.",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="message", type="string", example="OTP sent successfully")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Validation error.",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=422),
     *             @OA\Property(
     *                 property="errors",
     *                 type="object",
     *                 additionalProperties={
     *                     @OA\Property(type="array", @OA\Items(type="string"))
     *                 },
     *                 example={"email": {"The email field is required when type is email."}}
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Not Found error.",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=404),
     *             @OA\Property(property="message", type="string", example="The selected email is invalid.")
     *         )
     *     )
     * )
     */
    public function sendOtp(Request $request)
    {
        $request->validate([
            'type' => 'required|in:email,phone',
            'email' => 'required_if:type,email|email|exists:users,email',
            'phone' => 'required_if:type,phone|exists:users,phone',
        ]);

        $this->{$request->type === 'email' ? 'sendEmailOtp' : 'sendPhoneOtp'}($request);

        return $this->withSuccess(__('OTP sent successfully'));
    }

    /**
     * @OA\Post(
     *     path="/api/v1/auth/verify-email-or-phone",
     *     summary="Verify Email or Phone OTP",
     *     description="Verifies the OTP sent to the user's email or phone. Marks the email or phone as verified upon successful OTP verification.",
     *     tags={"Authentication"},
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *             required={"type"},
     *
     *             @OA\Property(
     *                 property="type",
     *                 type="string",
     *                 enum={"email", "phone"},
     *                 description="The type of verification, either email or phone."
     *             ),
     *             @OA\Property(
     *                 property="email",
     *                 type="string",
     *                 format="email",
     *                 description="The email address to verify. Required if `type` is `email`."
     *             ),
     *             @OA\Property(
     *                 property="phone",
     *                 type="string",
     *                 description="The phone number to verify. Required if `type` is `phone`."
     *             ),
     *             @OA\Property(
     *                 property="otp",
     *                 type="string",
     *                 description="The OTP sent to the email or phone."
     *             ),
     *             example={"type": "email", "email": "user@example.com", "otp": "123456"}
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Verification successful.",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="message", type="string", example="Email verified successfully")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=400,
     *         description="Already verified.",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=400),
     *             @OA\Property(property="message", type="string", example="Email already verified")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Validation error.",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=422),
     *             @OA\Property(
     *                 property="errors",
     *                 type="object",
     *                 additionalProperties={
     *                     @OA\Property(type="array", @OA\Items(type="string"))
     *                 },
     *                 example={"email": {"The email field is required when type is email."}}
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=401,
     *         description="Invalid OTP.",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=401),
     *             @OA\Property(property="message", type="string", example="Invalid OTP")
     *         )
     *     )
     * )
     */
    public function verifyEmailOrPhone(Request $request)
    {
        $request->validate([
            'type' => 'required|in:email,phone',
            'email' => 'required_if:type,email|email|exists:users,email',
            'phone' => 'required_if:type,phone|exists:users,phone',
            'otp' => 'required|numeric',
        ]);

        if (! $this->verifyOtp($request->type, $request->{$request->type}, $request->otp)) {
            return $this->withError(__('Invalid OTP'));
        }

        $message = __('Phone verified successfully');

        if ($request->type == 'phone') {
            $user = User::where('phone', $request->phone)->first();

            if (! $user) {
                return $this->withError(__('You need to add phone first.'));
            }

            if ($user->hasVerifiedPhone()) {
                return $this->withError(__('Phone already verified'));
            }
            $user->markPhoneAsVerified();

        } elseif ($request->type == 'email') {
            $user = User::where('email', $request->email)->first();
            if ($user->hasVerifiedEmail()) {
                return $this->withError(__('Email already verified'));
            }
            $user->markEmailAsVerified();
            $message = __('Email verified successfully');
        }

        return $this->withSuccess($message);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/auth/login-2fa",
     *     summary="Verify Email or Phone OTP",
     *     description="Verifies the OTP sent to the user's email or phone. Marks the email or phone as verified upon successful OTP verification.",
     *     tags={"Authentication"},
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *             required={"type"},
     *
     *             @OA\Property(
     *                 property="email",
     *                 type="string",
     *                 format="email",
     *                 description="The email address to verify. Required if `type` is `email`."
     *             ),
     *             @OA\Property(
     *                 property="otp",
     *                 type="string",
     *                 description="The OTP sent to the email or phone."
     *             ),
     *             example={"type": "email", "email": "user@example.com", "otp": "123456"}
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Verification successful.",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="message", type="string", example="Email verified successfully")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=400,
     *         description="Already verified.",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=400),
     *             @OA\Property(property="message", type="string", example="Email already verified")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Validation error.",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=422),
     *             @OA\Property(
     *                 property="errors",
     *                 type="object",
     *                 additionalProperties={
     *                     @OA\Property(type="array", @OA\Items(type="string"))
     *                 },
     *                 example={"email": {"The email field is required when type is email."}}
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=401,
     *         description="Invalid OTP.",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=401),
     *             @OA\Property(property="message", type="string", example="Invalid OTP")
     *         )
     *     )
     * )
     */
    public function twoFactorLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|numeric',
        ]);

        if (! $this->verifyOtp('email', $request->email, $request->otp)) {
            return $this->withError(__('Invalid OTP'));
        }

        $user = User::where('email', $request->email)->first();

        if (! $user->hasVerifiedEmail()) {
            return $this->withError(__('Email not verified'));
        }

        $token = $user->createToken(self::TOKEN_NAME)->plainTextToken;

        LoginEvent::dispatch($user);

        return $this->withSuccess([
            'token' => $token,
            'user' => $user->load('kyc'),
        ]);

    }

    /**
     * @OA\Post(
     *     path="/api/v1/auth/forgot-password",
     *     summary="Forgot Password",
     *     description="Allows users to reset their password by verifying an OTP sent to their email or phone.",
     *     tags={"Authentication"},
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *             required={"type", "otp", "password", "password_confirmation"},
     *
     *             @OA\Property(
     *                 property="type",
     *                 type="string",
     *                 enum={"email", "phone"},
     *                 description="The type of recovery method, either email or phone."
     *             ),
     *             @OA\Property(
     *                 property="email",
     *                 type="string",
     *                 format="email",
     *                 description="The email address of the user. Required if `type` is `email`."
     *             ),
     *             @OA\Property(
     *                 property="phone",
     *                 type="string",
     *                 description="The phone number of the user. Required if `type` is `phone`."
     *             ),
     *             @OA\Property(
     *                 property="otp",
     *                 type="string",
     *                 description="The OTP sent to the email or phone."
     *             ),
     *             @OA\Property(
     *                 property="password",
     *                 type="string",
     *                 format="password",
     *                 description="The new password for the user."
     *             ),
     *             @OA\Property(
     *                 property="password_confirmation",
     *                 type="string",
     *                 format="password",
     *                 description="Password confirmation must match the password."
     *             ),
     *             example={
     *                 "type": "email",
     *                 "email": "user@example.com",
     *                 "otp": "123456",
     *                 "password": "newpassword",
     *                 "password_confirmation": "newpassword"
     *             }
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Password reset successfully.",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="message", type="string", example="Password changed successfully")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="User not found.",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=404),
     *             @OA\Property(property="message", type="string", example="User not found")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Validation error.",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=422),
     *             @OA\Property(
     *                 property="errors",
     *                 type="object",
     *                 additionalProperties={
     *                     @OA\Property(type="array", @OA\Items(type="string"))
     *                 },
     *                 example={"email": {"The email field is required when type is email."}}
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=401,
     *         description="Invalid OTP.",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=401),
     *             @OA\Property(property="message", type="string", example="Invalid OTP")
     *         )
     *     )
     * )
     */
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'type' => 'required|in:email,phone',
            'email' => 'required_if:type,email|email|exists:users,email',
            'phone' => 'required_if:type,phone|exists:users,phone',
            'otp' => 'nullable',
            'password' => [
                'nullable',
                'confirmed',
                'min:8',
                Password::defaults()->letters()->mixedCase()->numbers()->symbols(),
            ],
        ]);

        $type = $request->type;
        $value = $request->{$type};
        $otp = $request->otp;
        $password = $request->password;
        $cacheKey = $this->generateKey("{$type}-verified", $value);

        if (! $password && ! Cache::has($cacheKey) && ! $otp) {
            throw ValidationException::withMessages(['otp' => __('otp is required')]);
        }

        // Step 1: OTP Verification
        if ($otp) {
            if (! $this->verifyOtp($type, $value, $otp)) {
                return $this->withError(__('Invalid OTP'));
            }

            Cache::rememberForever($cacheKey, fn () => json_encode([
                'type' => $type,
                'value' => $value,
            ]));

            return $this->withSuccess(__('OTP verified successfully'));
        }

        // Step 2: Password Change
        if (! Cache::has($cacheKey)) {
            return $this->withError(__('Please verify your OTP first'));
        }

        if (! $password) {
            throw ValidationException::withMessages(['password' => __('Password is required!')]);
        }

        $cacheValue = json_decode(Cache::get($cacheKey));
        $user = User::where($cacheValue->type, $cacheValue->value)->first();

        if (! $user) {
            return $this->withError(__('User not found'));
        }

        $user->update([
            'password' => Hash::make($password),
        ]);

        Cache::forget($cacheKey);

        return $this->withSuccess(__('Password changed successfully'));
    }

    /**
     * Verify OTP based on type (email or phone)
     */
    private function verifyOtp(string $type, string $value, string $otp): bool
    {
        // Allow static OTP in local environment for testing
        if (app()->environment('local') && $otp === '12345') {
            return true;
        }

        return $type === 'email'
            ? $this->verifyEmailOtp(new Request(['email' => $value, 'otp' => $otp]))
            : $this->verifyPhoneOtp(new Request(['phone' => $value, 'otp' => $otp]));
    }

    /**
     * @OA\Get(
     *     path="/api/v1/auth/kyc-forms",
     *     summary="Get KYC forms data",
     *     description="Get KYC forms data.",
     *     tags={"Authentication"},
     *
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(property="statusCode", type="integer", example=200),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *
     *                  @OA\Items(
     *                         type="object",
     *
     *                         @OA\Property(property="id", type="integer", example=1),
     *                         @OA\Property(property="level", type="string", example="John Doe"),
     *                     )
     *             )
     *         )
     *     )
     * )
     */
    public function getKycForms()
    {
        $kyc_forms = KycForm::orderBy('position', 'asc')->get();

        return $this->withSuccess($kyc_forms);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/auth/auth/kyc-forms",
     *     summary="Submit KYC form",
     *     description="Submit KYC form",
     *     tags={"Authentication"},
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *             required={"city", "state", "country", "address", "zip_code"},
     *
     *             @OA\Property(
     *                 property="city",
     *                 type="string",
     *                 description="Enter the the city"
     *             ),
     *             @OA\Property(
     *                 property="state",
     *                 type="string",
     *                 description="Enter the the state"
     *             ),
     *             @OA\Property(
     *                 property="country",
     *                 type="string",
     *                 description="Enter the the country"
     *             ),
     *             @OA\Property(
     *                 property="address",
     *                 type="string",
     *                 description="Enter the the address"
     *             ),
     *             @OA\Property(
     *                 property="zip_code",
     *                 type="string",
     *                 description="Enter the the zip_code"
     *             ),
     *             @OA\Property(
     *                 property="fields.dynamic_id",
     *                 type="string",
     *                 description="Dynamic fields",
     *             ),
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Password reset successfully.",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="message", type="string", example="Password changed successfully")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="User not found.",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=404),
     *             @OA\Property(property="message", type="string", example="User not found")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Validation error.",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=422),
     *             @OA\Property(
     *                 property="errors",
     *                 type="object",
     *                 additionalProperties={
     *                     @OA\Property(type="array", @OA\Items(type="string"))
     *                 },
     *                 example={"email": {"The email field is required when type is email."}}
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=401,
     *         description="Invalid OTP.",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=401),
     *             @OA\Property(property="message", type="string", example="Invalid OTP")
     *         )
     *     )
     * )
     */
    public function kycSubmit(UserKycRequest $request)
    {
        $user = auth('client')->user();
        try {
            DB::beginTransaction();

            if ($user->kyc && $user->kyc->status === KycStatusEnum::PENDING->value) {
                throw new CustomWebException(__('You are already registered as a user. Please wait for approval.'));
            }

            if ($user->is_kyc_verified) {
                return $this->withSuccess($user);
            }

            $user->update([
                'city' => $request->city,
                'state' => $request->state,
                'country' => $request->country,
                'address' => $request->address,
                'zip_code' => $request->zip_code,
            ]);

            if ($user->kyc) {
                $user->kyc->delete();
            }

            $kycSubmission = $user->kyc()->create([
                'status' => 'pending',
            ]);

            $fields = $request->fields;
            if ($fields && count($fields)) {
                foreach ($request->fields as $fieldId => $value) {
                    $kyc_form = KycForm::find($fieldId);

                    if (in_array($kyc_form->field_type, ['file', 'image'])) {
                        $value = $this->upload($value, 'kyc');
                    }

                    KycSubmissionForm::create([
                        'kyc_form_id' => $fieldId,
                        'kyc_submission_id' => $kycSubmission->id,
                        'value' => $value,
                    ]);
                }
            }

            DB::commit();

        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->withError($th->getMessage());
        }

        return $this->withSuccess(__('Kyc submitted successfully. Please wait for approval.'));
    }

    /**
     * @OA\Post(
     *     path="/api/v1/update-fcm-token",
     *     summary="Update FCM token for the user",
     *     description="Update the FCM token for the authenticated user.",
     *     tags={"Authentication"},
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *             required={"token"},
     *
     *             @OA\Property(
     *                 property="token",
     *                 type="string",
     *                 description="The FCM token to update"
     *             ),
     *             example={
     *                 "token": "fcm_token"
     *             }
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="FCM token updated successfully",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="message", type="string", example="Fcm token updated successfully")
     *         )
     *     )
     * )
     */
    public function updateFcmToken(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
        ]);

        $user = auth('client')->user();

        $user->update([
            'fcm_token' => $request->token,
        ]);

        return $this->withSuccess(__('Fcm token updated successfully'));
    }

    private function captchaVerify(Request $request)
    {
        if (! app()->isProduction()) {
            return true;
        }

        $recaptcha = config('extension.recaptcha');

        if ($recaptcha['is_enabled']) {

            $validate = Validator::make($request->all(), [
                'captcha_token' => 'required',
            ]);

            if ($validate->fails()) {
                throw new CustomWebException(__('Captcha verification failed'));
            }
        }

        $captcha_token = $request->get('captcha_token');

        if ($captcha_token && $recaptcha['is_enabled']) {
            $response = Http::post('https://www.google.com/recaptcha/api/siteverify?secret='.$recaptcha['secret_key'].'&response='.$captcha_token);
            if ($response->json()['success']) {
                return true;
            }

            throw new CustomWebException(__('Captcha verification failed'));
        }
    }

    private function checkUserIsBanned($user)
    {
        throw_if(! $user->email_verified_at, new CustomWebException(__('Your account is not verified. Please verify your account.')));
        throw_if($user->status == 'banned', new CustomWebException(__('Your account is banned. Please contact admin.')));
    }
}
