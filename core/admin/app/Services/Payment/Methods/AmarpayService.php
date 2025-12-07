<?php

namespace App\Services\Payment\Methods;

use App\Exceptions\PaymentProcessingException;
use App\Models\PaymentMethod;
use App\Services\Payment\Payable;
use App\Services\Payment\Traits\PaymentServiceHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AmarpayService extends AbstractPayment
{
    use PaymentServiceHelper;

    const AMARPAY_SUCCESS = 2;

    const AMARPAY_FAILED = 7;

    private $storeId;

    private $signatureKey;

    private $baseUrl;

    private $successUrl;

    private $failedUrl;

    public function pay(Payable $payable, ?array $rest = [])
    {
        $this->setUp($payable->getMethod(), $payable->getPid());

        $response = $this->makePayment($payable, $rest);

        $payment = $this->createPayment($payable);

        return [
            'payment' => $payment,
            'response' => [
                'payment_url' => $response['url'],
            ],
        ];
    }

    public function handleWebhook(Request $request)
    {
        if (! $request->input('mer_txnid')) {
            throw new PaymentProcessingException('Invalid request');
        }

        $payment = $this->getPaymentByPid($request->mer_txnid);

        $this->setUp($this->getPaymentMethod('amarpay'));

        $queryParams = [
            'request_id' => $request->mer_txnid,
            'store_id' => $this->storeId,
            'signature_key' => $this->signatureKey,
            'type' => 'json',
        ];

        $urlPath = 'api/v1/trxcheck/request.php';

        $response = Http::baseUrl($this->baseUrl)
            ->withQueryParameters($queryParams)
            ->get($urlPath);

        $data = $response->json();

        $payment->update([
            'gateway_id' => $data['pg_txnid'],
        ]);

        if ($response->failed() || ! isset($data['status_code']) || $data['status_code'] == self::AMARPAY_FAILED) {
            return [
                'status' => self::FAILED,
                'payment' => $payment,
            ];
        }

        if ($response->successful() && isset($data['status_code']) && $data['status_code'] == self::AMARPAY_SUCCESS) {
            return [
                'status' => self::SUCCESS,
                'payment' => $payment,
            ];
        }
        throw new PaymentProcessingException('Invalid request', code: 1);
    }

    public function handleSuccess(Request $request)
    {
        if (! $request->filled(['mer_txnid'])) {
            throw new PaymentProcessingException('Invalid request');
        }

        $this->setUp($this->getPaymentMethod('amarpay'));

        $queryParams = [
            'request_id' => $request->mer_txnid,
            'store_id' => $this->storeId,
            'signature_key' => $this->signatureKey,
            'type' => 'json',
        ];

        $urlPath = 'api/v1/trxcheck/request.php';

        $response = Http::baseUrl($this->baseUrl)
            ->withQueryParameters($queryParams)
            ->get($urlPath);

        $data = $response->json();

        if ($response->failed() || ! isset($data['status_code']) || $data['status_code'] != self::AMARPAY_SUCCESS) {
            throw new PaymentProcessingException('Failed to verify payment');
        }

        $payment = $this->getPaymentByPid($request->mer_txnid);

        $payment->update([
            'gateway_id' => $data['pg_txnid'],
        ]);

        return $payment->payment_identifier;
    }

    public function handleFailed(Request $request)
    {
        throw new PaymentProcessingException('Payment failed');
    }

    private function makePayment(Payable $payable)
    {
        $user = auth('client')->user();

        $data = [
            'store_id' => $this->storeId,
            'tran_id' => $payable->getPid(),
            'success_url' => $this->successUrl,
            'fail_url' => $this->failedUrl,
            'cancel_url' => $this->failedUrl,
            'amount' => $payable->getConvertedAmount(),
            'currency' => $payable->getCurrency(),
            'signature_key' => $this->signatureKey,
            'desc' => 'Deposit to '.config('app.name'),
            'cus_name' => $user->full_name,
            'cus_email' => $user->email,
            'cus_phone' => $user->phone,
            'type' => 'json',
        ];

        $headers = [
            'Content-Type' => 'application/json',
        ];

        $response = Http::withHeaders($headers)->post($this->baseUrl.'/jsonpost.php', $data);

        $data = $response->json();

        if ($response->failed() || ! isset($data['result']) || $data['result'] != 'true') {
            throw new PaymentProcessingException('Failed to make payment');
        }

        return [
            'url' => $response['payment_url'],
        ];
    }

    private function setUp(PaymentMethod $paymentMethod)
    {
        $config = $paymentMethod->meta;

        $this->storeId = $config['store_id'];
        $this->signatureKey = $config['signature_key'];

        $this->baseUrl = $paymentMethod->is_test ? 'https://sandbox.aamarpay.com' : 'https://secure.aamarpay.com';

        $this->successUrl = $this->getReturnUrl($paymentMethod, null, 'success');
        $this->failedUrl = $this->getReturnUrl($paymentMethod, null, 'failed');
    }
}
