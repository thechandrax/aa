<?php

namespace App\Http\Controllers\Api\V1\Client;

use App\Http\Controllers\Controller;
use App\Models\Contest;
use App\Models\Currency;
use App\Models\Language;
use App\Models\Menu;
use App\Models\Page;
use App\Models\PaymentMethod;
use App\Models\Quiz;
use App\Models\Subscription;
use App\Models\Testimonial;
use App\Traits\Formatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class MiscController extends Controller
{
    use Formatter;

    /**
     * @OA\Get(
     *     path="/api/v1/info",
     *     summary="Get application info",
     *     description="Retrieve application information including extra services like reCAPTCHA settings.",
     *     tags={"App Configuration"},
     *
     *     @OA\Response(
     *         response=200,
     *         description="Application info fetched successfully",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="extra_service", type="object",
     *                     @OA\Property(property="recaptcha", type="object",
     *                         @OA\Property(property="is_enabled", type="boolean"),
     *                         @OA\Property(property="site_key", type="string")
     *                     )
     *                 ),
     *                 @OA\Property(property="rifa", type="object")
     *             )
     *         )
     *     )
     * )
     */
    public function getInfo()
    {
        $info = config('application_info');

        $extra_service = config('extra_service');

        $extensions = config('extension');

        $firebase = readJsonFile('storage/firebase/cloud-messaging.json');

        return $this->withSuccess([
            'application_info' => $info,
            'extensions' => $extensions,
            'service_switch' => $extra_service,
            'firebase' => $firebase ?? null,
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/app-robots",
     *     summary="Get robots.txt content",
     *     description="Retrieve the contents of the robots.txt file.",
     *     tags={"App Configuration"},
     *
     *     @OA\Response(
     *         response=200,
     *         description="robots.txt content fetched successfully",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="data", type="string", example="User-agent: *\nDisallow: /admin/")
     *         )
     *     )
     * )
     */
    public function getRobots()
    {
        $rules = [];

        if (file_exists(public_path('robots.txt'))) {
            $lines = file(public_path('robots.txt'), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

            $currentUserAgent = null;

            foreach ($lines as $line) {
                $line = trim($line);
                if (stripos($line, 'User-agent:') === 0) {
                    $currentUserAgent = trim(substr($line, strlen('User-agent:')));
                    $rules[$currentUserAgent] = [
                        'userAgent' => $currentUserAgent,
                        'allow' => [],
                        'disallow' => [],
                    ];
                } elseif (stripos($line, 'Disallow:') === 0 && $currentUserAgent !== null) {
                    $value = trim(substr($line, strlen('Disallow:')));
                    $rules[$currentUserAgent]['disallow'][] = $value;
                } elseif (stripos($line, 'Allow:') === 0 && $currentUserAgent !== null) {
                    $value = trim(substr($line, strlen('Allow:')));
                    $rules[$currentUserAgent]['allow'][] = $value;
                }
            }
        }

        $result = [
            'rules' => array_values($rules), // reset keys
            'sitemap' => config('application_info.frontend_url').'/sitemap.xml',
        ];

        return $this->withSuccess($result);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/app-sitemap",
     *     summary="Get sitemap.xml content",
     *     description="Retrieve the contents of the sitemap.xml file.",
     *     tags={"App Configuration"},
     *
     *     @OA\Response(
     *         response=200,
     *         description="sitemap.xml content fetched successfully",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="data", type="string", example="<url><loc>https://example.com/</loc></url>")
     *         )
     *     )
     * )
     */
    public function getSitemap()
    {
        $sitemap = [];

        if (file_exists(public_path('sitemap.xml'))) {
            $xml = simplexml_load_file(public_path('sitemap.xml'));
            $json = json_decode(json_encode($xml), true);

            return $this->withSuccess($json['url'] ?? []);
        }

        return $this->withSuccess($sitemap);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/lang/{local}",
     *     summary="Change language",
     *     description="Change the application language by loading translations for the selected language.",
     *     tags={"App Configuration"},
     *
     *     @OA\Parameter(
     *         name="local",
     *         in="path",
     *         required=true,
     *         description="Language code (e.g., 'en', 'es')",
     *
     *         @OA\Schema(type="string")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Language translations loaded successfully",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Language not found",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Language not found")
     *         )
     *     )
     * )
     */
    public function changeLang($local)
    {
        $lang = Language::where('code', $local)->first();

        if (! $lang) {
            return $this->withError('Language not found');
        }

        $file = getJsonFile($lang->language_file);

        Cache::put('frontend_lang_code'.\request()->ip(), $lang->code);

        return $this->withSuccess($file);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/langs",
     *     summary="Get list of active languages",
     *     description="Retrieve the list of active languages in the system.",
     *     tags={"App Configuration"},
     *
     *     @OA\Response(
     *         response=200,
     *         description="List of active languages fetched successfully",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="data", type="array",
     *
     *                 @OA\Items(
     *                     type="object",
     *
     *                     @OA\Property(property="name", type="string"),
     *                     @OA\Property(property="code", type="string")
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function getLangs()
    {

        $langs = Cache::rememberForever('lang_list', function () {
            return Language::where('status', 'active')->select('name', 'code', 'flag_code')->get();
        });

        return $this->withSuccess($langs);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/menus",
     *     summary="Get list of active menus",
     *     description="Retrieve the list of active menus including their title, slug, and content.",
     *     tags={"App Configuration"},
     *
     *     @OA\Response(
     *         response=200,
     *         description="List of active menus fetched successfully",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="data", type="array",
     *
     *                 @OA\Items(
     *                     type="object",
     *
     *                     @OA\Property(property="title", type="string"),
     *                     @OA\Property(property="slug", type="string"),
     *                     @OA\Property(property="content", type="string"),
     *                     @OA\Property(property="type", type="string")
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function getMenus(Request $request)
    {
        $menus = Cache::rememberForever('menu_list', function () {
            return Menu::with([
                'items' => function ($query) {
                    $query->with(['children:id,title,url,parent_id,menu_id,page_id,order', 'page:id,slug'])
                        ->whereNull('parent_id')
                        ->orderBy('order', 'asc')
                        ->select('title', 'url', 'id', 'parent_id', 'menu_id', 'page_id', 'order');
                },
            ])
                ->select('name', 'slug', 'id')
                ->active()
                ->get();
        });

        return $this->withSuccess($menus);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/get-page/{slug}",
     *     summary="Get a specific page by slug",
     *     description="Retrieve a specific page based on its slug.",
     *     tags={"App Configuration"},
     *
     *     @OA\Response(
     *         response=200,
     *         description="List of active pages fetched successfully",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="data", type="array",
     *
     *                 @OA\Items(
     *                     type="object",
     *
     *                     @OA\Property(property="title", type="string"),
     *                     @OA\Property(property="slug", type="string"),
     *                     @OA\Property(property="content", type="string"),
     *                     @OA\Property(property="type", type="string")
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function getPages()
    {
        $pages = Cache::rememberForever('pages_list', function () {
            return Page::where('status', 'active')
                ->with('sections')
                ->get();
        });

        return $this->withSuccess($pages);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/testimonials",
     *     summary="Get active testimonials",
     *     description="Retrieve the list of active testimonials.",
     *     tags={"App Configuration"},
     *
     *     @OA\Response(
     *         response=200,
     *         description="List of active testimonials fetched successfully",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="data", type="array",
     *
     *                 @OA\Items(
     *                     type="object",
     *
     *                     @OA\Property(property="name", type="string"),
     *                     @OA\Property(property="testimonial", type="string")
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function getTestimonials()
    {
        $testimonials = Cache::rememberForever('testimonials_list', function () {
            return Testimonial::where('status', 'active')->get();
        });

        return $this->withSuccess($testimonials);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/page-seo",
     *     summary="Get SEO settings for specific pages",
     *     description="Retrieve the SEO settings for a specific page, blog, or contest based on slug.",
     *     tags={"App Configuration"},
     *
     *     @OA\Parameter(
     *         name="type",
     *         in="query",
     *         required=true,
     *         description="Content type (page, blog, contest)",
     *
     *         @OA\Schema(type="string")
     *     ),
     *
     *     @OA\Parameter(
     *         name="slug",
     *         in="query",
     *         required=true,
     *         description="Slug of the page, blog, or contest",
     *
     *         @OA\Schema(type="string")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="SEO settings fetched successfully",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="seo", type="object"),
     *                 @OA\Property(property="default", type="object")
     *             )
     *         )
     *     )
     * )
     */
    public function getPageSeo(Request $request)
    {
        $slug = $request->get('slug');
        $type = $request->get('type'); // quiz or contest

        $defaultSeo = config('seo', []);
        $frontendUrl = config('application_info.frontend_url');

        $pageSeo = [];

        if ($type === 'quiz' || $type === 'contest') {
            $model = $type === 'quiz' ? Quiz::query() : Contest::query();

            $seoData = $model->whereRelation('translations', fn ($query) => $query->where('slug', $slug)
            )->first();

            $translation = $seoData?->translation;

            $pageSeo = [
                'title' => $translation?->title ?? null,
                'description' => $translation?->description ?? null,
                'image' => $seoData?->image ?? null,
                'keywords' => isset($translation->tags) ? implode(',', (array) $translation->tags) : null,
            ];
        } else {
            $page = Page::where('slug', $slug)->first();
            $seoData = $page?->seo;
            $pageSeo = [
                'title' => $seoData['title'] ?? null,
                'description' => $seoData['description'] ?? null,
                'image' => $seoData['image'] ?? null,
                'keywords' => isset($seoData['keywords']) && is_array($seoData['keywords'])
                    ? implode(',', $seoData['keywords'])
                    : ($seoData['keywords'] ?? null),
            ];
        }

        // Merge with default SEO config
        $finalSeo = array_merge($defaultSeo, array_filter($pageSeo));
        $finalSeo['app_url'] = $frontendUrl;

        return $this->withSuccess($finalSeo);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/pwa-manifest",
     *     summary="Get PWA manifest",
     *     description="Retrieve the PWA manifest for the application.",
     *     tags={"App Configuration"},
     *
     *     @OA\Response(
     *         response=200,
     *         description="PWA manifest fetched successfully",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="pwa", type="object"),
     *                 @OA\Property(property="default", type="object")
     *             )
     *         )
     *     )
     * )
     */
    public function getPwa(Request $request)
    {
        $pwa = config('pwa', []);

        return $this->withSuccess($pwa);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/currencies",
     *     summary="Get list of currencies",
     *     description="Retrieve a list of all available currencies with their rates and symbols.",
     *     tags={"App Configuration"},
     *
     *     @OA\Response(
     *         response=200,
     *         description="Currencies list fetched successfully",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="data", type="array",
     *
     *                 @OA\Items(
     *                     type="object",
     *
     *                     @OA\Property(property="code", type="string"),
     *                     @OA\Property(property="symbol_position", type="string"),
     *                     @OA\Property(property="symbol", type="string"),
     *                     @OA\Property(property="rate", type="number")
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function getCurrencies()
    {
        $currencies = Cache::rememberForever('currencies_list', function () {
            return Currency::select(
                'code',
                'symbol',
                'symbol_position',
                'thousand_separator',
                'decimal_separator',
                'precision',
                'rate',
                'is_default',
            )->get();
        });

        return $this->withSuccess($currencies);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/payment-gateways",
     *     summary="Get list of payment gateways",
     *     description="Retrieve a list of all available payment gateways with their rates and symbols.",
     *     tags={"App Configuration"},
     *
     *     @OA\Response(
     *         response=200,
     *         description="gateways list fetched successfully",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="data", type="array",
     *
     *                 @OA\Items(
     *                     type="object",
     *
     *                     @OA\Property(property="code", type="string"),
     *                     @OA\Property(property="symbol_position", type="string"),
     *                     @OA\Property(property="symbol", type="string"),
     *                     @OA\Property(property="rate", type="number")
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function getPaymentGateways()
    {
        $gateways = Cache::rememberForever('payment_method_list', function () {
            return PaymentMethod::where('status', 'active')->get()->map(function ($paymentMethod) {
                $method = $paymentMethod->toArray();
                if ($paymentMethod->type !== 'manual') {
                    unset($method['meta']);
                }

                return $method;
            });
        });

        return $this->withSuccess($gateways);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/subscribe-newsletter",
     *     summary="Subscribe to newsletter",
     *     description="Subscribe to the newsletter.",
     *     tags={"App Configuration"},
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *             required={"email"},
     *
     *             @OA\Property(
     *                 property="email",
     *                 type="string",
     *                 description="The email address to subscribe to the newsletter."
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *          description="Success",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="message", type="string", example="You have successfully subscribed to the newsletter."),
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
     *             )
     *         )
     *     )
     * )
     */
    public function subscribeNewsletter(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        Subscription::firstOrCreate([
            'email' => $request->email,
        ]);

        return $this->withSuccess(__('You have successfully subscribed to our newsletter.'));
    }

    /**
     * @OA\Post(
     *     path="/api/v1/unsubscribe",
     *     summary="Unsubscribe from newsletter",
     *     description="Unsubscribe from the newsletter.",
     *     tags={"App Configuration"},
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *             required={"email"},
     *
     *             @OA\Property(
     *                 property="email",
     *                 type="string",
     *                 description="The email address to subscribe to the newsletter."
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *          description="Success",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="message", type="string", example="You have successfully subscribed to the newsletter."),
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
     *             )
     *         )
     *     )
     * )
     */
    public function unsubscribe($email)
    {
        Subscription::where('email', $email)->delete();

        return $this->withSuccess(__('You have successfully unsubscribed from our newsletter.'));
    }
}
