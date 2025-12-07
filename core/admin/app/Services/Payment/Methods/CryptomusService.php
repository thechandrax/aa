<?php

namespace App\Services\Payment\Methods;

use App\Exceptions\PaymentProcessingException;
use App\Models\PaymentMethod;
use App\Services\Payment\Payable;
use App\Services\Payment\Traits\PaymentServiceHelper;
use GuzzleHttp\Client;
use Illuminate\Http\Request;

class CryptomusService extends AbstractPayment
{
    use PaymentServiceHelper;

    private $base_url = '';

    private $payment_key;

    private $merchant_key;

    public function pay(Payable $payable, $rest = [])
    {
        $this->setUp($payable->getMethod());

        $response = $this->makePayment($payable);

        $payment = $this->createPayment($payable);

        return [
            'payment' => $payment,
            'response' => [
                'payment_url' => $response->url,
            ],
        ];
    }

    public function handleWebhook(Request $request)
    {
        $data = $request->all();
        $sign = $data['sign'] ?? '';

        if (! $sign) {
            throw new PaymentProcessingException(__('Sign not found'));
        }

        unset($data['sign']);

        $this->setUp($this->getPaymentMethod('cryptomus'));

        $payload = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $hash = hash_hmac('sha256', $payload, $this->payment_key);

        if (! hash_equals($hash, $sign)) {
            return new PaymentProcessingException(__('Invalid signature'));
        }

        if ($data['status'] !== 'paid') {
            return new PaymentProcessingException(__('Payment is not successful'));
        }

        return $data['order_id'] ?? '';
    }

    public function handleSuccess(Request $request)
    {
        if (! $request->filled('reference')) {
            throw new PaymentProcessingException('Transaction reference not found');
        }
        // check if the reference id is already in use
        $result = $this->paymentInfo($this->getPaymentMethod('cryptomus'));

        return match ($result['status']) {
            'paid' => [
                'status' => self::SUCCESS,
                'payment' => $this->getPaymentByPid($request->reference),
            ],
            'failed' => [
                'status' => self::FAILED,
                'payment' => $this->getPaymentByPid($request->reference),
            ],
            'cancelled' => [
                'status' => self::CANCELLED,
                'payment' => $this->getPaymentByPid($request->reference),
            ],
            default => throw new PaymentProcessingException(__('Payment not found'), code: 1),
        };
    }

    public function handleFailed(Request $request)
    {
        throw new PaymentProcessingException('Payment failed');
    }

    public function testWebhook(Request $request)
    {
        $this->setUp($this->getPaymentMethod('cryptomus'));

        $payment = $this->getPaymentByPid($request->pid);

        $data = [
            'uuid' => $payment->gateway_id,
            'url_callback' => route('payment.webhooks', ['gateway' => 'cryptomus', 'reference' => $request->pid]),
            'currency' => 'ETH',
            'network' => 'eth',
            'status' => 'paid',
        ];

        $response = $this->withSign($data)->post('/test-webhook/payment', [
            'body' => json_encode($data),
        ]);

        $response = $this->guzzleResponseFormat($response);

        if (! isset($response['state']) || $response['state'] === 1) {
            throw new PaymentProcessingException(__('Payment not found!'));
        }

        return $response['result'];
    }

    private function paymentInfo(PaymentMethod $paymentMethod)
    {
        $data = [
            'uuid' => $paymentMethod->gateway_id,
        ];

        $response = $this->withSign($data)->post('payment/info', [
            'body' => json_encode($data),
        ]);

        if (! isset($response['state']) || $response['state'] === 1) {
            throw new PaymentProcessingException(__('Payment not found!'));
        }

        return $response['result'];
    }

    private function makePayment(Payable $payable)
    {
        $data = array_filter([
            'amount' => intval($payable->getConvertedAmount() * 100),
            'order_id' => $payable->getPid(),
            'url_return' => $this->getReturnUrl($payable->getMethod(), pid: $payable->getPid(), status: 'failed'),
            'url_callback' => $this->getWebHookUrl($payable->getMethod()),
            'url_success' => $this->getReturnUrl($payable->getMethod(), pid: $payable->getPid(), status: 'success'),
            'currency' => $payable->getCurrency(),
        ]);

        $response = $this->withSign($data)->post($this->base_url.'/payment', [
            'body' => json_encode($data),
        ]);

        if (isset($response['result']['url'])) {

            $payable->setGatewayId($response['result']['uuid']);

            return $response['result']['url'];
        }

        throw new PaymentProcessingException('Payment failed');
    }

    private function setUp(PaymentMethod $paymentMethod)
    {
        $config = $paymentMethod->meta;

        if (! isset($config['merchant_uuid']) || ! isset($config['payout_key'])) {
            throw new PaymentProcessingException(__('Something want wrong!'));
        }

        $this->payment_key = $config['payout_key'];

        $this->merchant_key = $config['merchant_uuid'];

        $this->base_url = 'https://api.cryptomus.com/v1';
    }

    /**
     * Adds a sign to the client, which is used to verify the request.
     *
     * @param  array  $data  The data to sign.
     * @return \GuzzleHttp\Client The client with the sign.
     */
    private function withSign($data): Client
    {
        $payload = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $sign = hash_hmac('sha256', $payload, $this->payment_key);

        return new Client([
            'headers' => [
                'merchant' => $this->merchant_key,
                'sign' => $sign,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
        ]);
    }
}
