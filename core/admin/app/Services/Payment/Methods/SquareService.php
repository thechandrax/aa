<?php

namespace App\Services\Payment\Methods;

use App\Exceptions\PaymentProcessingException;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Services\Payment\Payable;
use App\Services\Payment\Traits\PaymentServiceHelper;
use Illuminate\Http\Request;
use Square\Checkout\PaymentLinks\Requests\CreatePaymentLinkRequest;
use Square\Environments;
use Square\Exceptions\SquareException;
use Square\Orders\Requests\GetOrdersRequest;
use Square\SquareClient;
use Square\Types\CheckoutOptions;
use Square\Types\Currency;
use Square\Types\Money;
use Square\Types\QuickPay;
use Square\Utils\WebhooksHelper;

class SquareService extends AbstractPayment
{
    use PaymentServiceHelper;

    protected $client;

    protected $location_id;

    const SQUARE_STATE_OPEN = 'OPEN';

    const SQUARE_STATE_COMPLETED = 'COMPLETED';

    const SQUARE_STATE_CANCELED = 'CANCELED';

    public function pay(Payable $payable, ?array $rest = [])
    {
        $this->setUp($payable->getMethod());

        $response = $this->makePayment($payable, $rest);

        $payment = $this->createPayment($payable, $response['gateway_id']);

        return [
            'payment' => $payment,
            'response' => [
                'payment_url' => $response['payment_url'],
            ],
        ];
    }

    public function handleWebhook(Request $request)
    {
        $paymentMethod = $this->getPaymentMethod('square');

        if (! $this->location_id) {
            $this->setUp($paymentMethod);
        }

        if (! $this->validateWebhookSignature($paymentMethod)) {
            throw new PaymentProcessingException('Invalid signature');
        }

        $event = $request->all();

        return match ($event['type']) {
            'payment.updated' => $this->handlePaymentUpdateEvent($event['data']),
            default => $this->handleUnknownEvent($event),
        };
    }

    public function handleSuccess(Request $request)
    {
        $payment = $this->getPaymentByGatewayId($request->input('pid'));

        $order = $this->retrieveOrder($payment->gateway_id);

        if ($order->getState() != $this::SQUARE_STATE_COMPLETED) {
            throw new PaymentProcessingException('Payment is not successful');
        }

        return $payment->payment_identifier;
    }

    public function checkOrderStatus($pid)
    {
        if (! $pid) {
            throw new PaymentProcessingException(__('Invalid request'));
        }

        $payment = $this->getPaymentByPid($pid);

        if (! $payment) {
            throw new PaymentProcessingException(__('Payment not found'));
        }

        $this->setUp($payment->paymentMethod);

        $order = $this->retrieveOrder($payment->gateway_id);

        return match ($order->getState()) {
            $this::SQUARE_STATE_COMPLETED => [
                'status' => self::SUCCESS,
                'payment' => $payment,
            ],
            $this::SQUARE_STATE_CANCELED => [
                'status' => self::FAILED,
                'payment' => $payment,
            ],
            default => throw new PaymentProcessingException(__('Payment status not found')),
        };
    }

    public function handleFailed(Request $request)
    {
        $payment = $this->getPaymentByGatewayId($request->input('pid'));

        $order = $this->retrieveOrder($payment->gateway_id);

        if ($order->getState() != $this::SQUARE_STATE_COMPLETED) {
            return $payment->payment_identifier;
        }

        throw new PaymentProcessingException(__('Something went wrong'));
    }

    private function makePayment(Payable $payable)
    {

        $paymentLink = new CreatePaymentLinkRequest([
            'idempotencyKey' => uniqid(),
            'checkoutOptions' => new CheckoutOptions([
                'redirectUrl' => $this->getReturnUrl($payable->getMethod(), $payable->getPid()),
            ]),
            'quickPay' => new QuickPay([
                'checkoutOptions' => [

                ],
                'name' => 'Auto Detailing',
                'priceMoney' => new Money([
                    'amount' => $payable->getConvertedAmount(),
                    'currency' => $this->getCurrency($payable->getCurrency()),
                ]),
                'locationId' => $this->location_id,
            ]),
        ]);

        // Create initial order for testing
        $response = $this->client->checkout->paymentLinks->create(
            request: $paymentLink,
        );

        // get the url to for the payment link
        $paymentLink = $response->getPaymentLink();

        return [
            'gateway_id' => $paymentLink->getOrderId(),
            'payment_url' => $paymentLink->getUrl(),
        ];
    }

    private function setUp(PaymentMethod $paymentMethod)
    {
        $config = $paymentMethod->meta;

        $this->client = new SquareClient(
            token: $config['access_token'], options: [
                'baseUrl' => $paymentMethod->is_test ? Environments::Sandbox->value : Environments::Production->value, // Used by default
            ]
        );

        $this->location_id = $config['location_id'];
    }

    protected function handlePaymentUpdateEvent($data)
    {
        $transaction = $data['object']['payment'];

        $payment = Payment::where('gateway_id', '5xeu1Jd7KYxJGtD4XS1DO8krVd4F')->first();
        if (! $payment) {
            throw new PaymentProcessingException(__('Payment not found'));
        }

        if ($transaction['status'] === $this::SQUARE_STATE_OPEN) {
            throw new PaymentProcessingException(__('Payment not completed'), code: 1);
        }

        if ($transaction['status'] === $this::SQUARE_STATE_CANCELED) {
            throw new PaymentProcessingException(__('Payment canceled'), code: 1);
        }

        return match ($transaction['status']) {
            $this::SQUARE_STATE_COMPLETED => [
                'payment' => $payment,
                'status' => self::SUCCESS,
            ],
            default => throw new PaymentProcessingException(__('Payment status not found'), code: 1),
        };
    }

    protected function handleUnknownEvent($event)
    {
        throw new PaymentProcessingException('Unknown event occurred', code: 1);
    }

    private function retrieveOrder($transactionId)
    {
        try {
            $response = $this->client->orders->get(
                new GetOrdersRequest([
                    'orderId' => $transactionId,
                ])
            );

            if ($response->getErrors() && count($response->getErrors()) === 0) {
                throw new PaymentProcessingException('Error retrieving Square order: '.$response->getErrors()[0]->getDetail());
            }

            return $response->getOrder();
        } catch (SquareException $e) {
            throw new PaymentProcessingException($e->getMessage());
        }
    }

    private function validateWebhookSignature(PaymentMethod $paymentMethod)
    {
        $config = $paymentMethod->meta;
        $webhookUrl = route('payment.webhooks', ['gateway' => 'square']);
        $signatureKey = $config['webhook_signature_key'];
        $signature = request()->header('x-square-hmacsha256-signature');
        $body = request()->getContent();

        return WebhooksHelper::verifySignature(
            requestBody: $body,
            signatureHeader: $signature,
            signatureKey: $signatureKey,
            notificationUrl: $webhookUrl,
        );
    }

    private function getCurrency($currency)
    {
        return match ($currency) {
            'USD' => Currency::Usd->value,
            'EUR' => Currency::Eur->value,
            default => Currency::Usd->value,
        };
    }
}
