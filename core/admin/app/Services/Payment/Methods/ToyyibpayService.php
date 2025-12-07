<?php

namespace App\Services\Payment\Methods;

use App\Exceptions\PaymentProcessingException;
use App\Models\PaymentMethod;
use App\Services\Payment\Payable;
use App\Services\Payment\Traits\PaymentServiceHelper;
use GuzzleHttp\Client;
use Illuminate\Http\Request;

class ToyyibpayService extends AbstractPayment
{
    use PaymentServiceHelper;

    private $secretKey;

    private $toyyibpayUrl;

    const PAYMENT_SUCCESS = 1;

    const PAYMENT_PENDING = 2;

    const PAYMENT_FAILED = 3;

    private Client $client;

    public function pay(Payable $payable, $rest = [])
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
        $this->setUp($this->getPaymentMethod('toyyibpay'));

        if ($request->missing(['billcode'])) {
            throw new PaymentProcessingException(__('Bill code not found'));
        }

        $billCode = $request->billcode;

        $billContent = $this->getTransactionByBillCode($billCode);

        $payment = $this->getPaymentByPid($billContent['billExternalReferenceNo']);

        if (! $payment) {
            throw new PaymentProcessingException(__('Payment is not found'));
        }

        return match ($billContent['billpaymentStatus']) {
            self::PAYMENT_SUCCESS => [
                'status' => self::SUCCESS,
                'payment' => $payment,
            ],
            self::PAYMENT_FAILED => [
                'status' => self::FAILED,
                'payment' => $payment,
            ],
            default => throw new PaymentProcessingException(__('Payment is not successful')),
        };
    }

    public function handleSuccess(Request $request)
    {
        $this->setUp($this->getPaymentMethod('toyyibpay'));

        if (! $request->filled(['billcode'])) {
            throw new PaymentProcessingException(__('Bill code not found'));
        }

        $billCode = $request->billcode;

        $billContent = $this->getTransactionByBillCode($billCode);

        $payment = $this->getPaymentByPid($billContent['billExternalReferenceNo']);

        if (! $payment) {
            throw new PaymentProcessingException(__('Payment is not found'));
        }

        if ($billContent['billpaymentStatus'] == self::PAYMENT_SUCCESS) {
            return $payment->payment_identifier;
        }

        throw new PaymentProcessingException(__('Payment is not successful'));
    }

    public function handleFailed(Request $request)
    {
        if ($request->missing(['billcode'])) {
            throw new PaymentProcessingException(__('Bill code not found'));
        }

        $billCode = $request->billcode;

        $billContent = $this->getTransactionByBillCode($billCode);

        $payment = $this->getPaymentByPid($billContent['billExternalReferenceNo']);

        if (! $payment) {
            throw new PaymentProcessingException(__('Payment is not found'));
        }

        if ($billContent['billpaymentStatus'] == self::PAYMENT_FAILED) {
            return $payment->payment_identifier;
        }

        throw new PaymentProcessingException(__('Payment is not found'));
    }

    public function getTransactionByBillCode($billCode)
    {
        $this->setUp($this->getPaymentMethod('toyyibpay'));

        $response = $this->client->post('/index.php/api/getBillTransactions', [
            'form_params' => [
                'billCode' => $billCode,
            ],
        ]);

        $body = $this->guzzleResponseFormat($response);
        $billContent = $body[0] ?? null;

        if (! $billContent) {
            throw new PaymentProcessingException(__('Bill content not found'));
        }

        $pid = $billContent['billExternalReferenceNo'];

        $payment = $this->getPaymentByPid($pid);

        $payment->gateway_id = $billCode;
        $payment->save();

        return $billContent;
    }

    private function makePayment(Payable $payable, $rest): array
    {
        $user = auth('client')->user();

        $category = $this->createCategory($payable->getMethod()->name, 'Pay with '.$payable->getMethod()->name);

        $categoryCode = $category['CategoryCode'];
        $options = [
            'categoryCode' => $categoryCode,
            'billName' => 'Deposit',
            'billDescription' => 'Deposit to your account',
            'billPriceSetting' => 1,
            'billPayorInfo' => 1,
            'billAmount' => $payable->getConvertedAmount() * 100,
            'billReturnUrl' => $this->getReturnUrl($payable->getMethod(), $payable->getPid()),
            'billCallbackUrl' => $this->getWebhookUrl($payable->getMethod()),
            'billExternalReferenceNo' => $payable->getPid(),
            'billTo' => $user->full_name,
            'billEmail' => $user->email,
            'billPhone' => $user->phone,
            'billSplitPayment' => 0,
            'billSplitPaymentArgs' => '',
            'billPaymentChannel' => 2,
            'billDisplayMerchant' => 1,
            'billContentEmail' => 'Thank you for choosing our platform!',
            'billChargeToCustomer' => null,
        ];

        $bill = $this->createBill($options);
        if (! $bill) {
            throw new PaymentProcessingException(__('Bill not created'));
        }
        if (isset($bill?->status) && $bill?->status === 'error') {
            throw new PaymentProcessingException($bill->msg);
        }

        $billCode = null;

        if (is_array($bill)) {
            $bill = $bill[0];
            $billCode = $bill['BillCode'];
        } else {
            $billCode = $bill->billCode;
        }

        return [
            'payment_url' => $this->billPaymentLink($billCode),
            'gateway_id' => $billCode,
        ];
    }

    private function billPaymentLink($billCode)
    {
        return $this->toyyibpayUrl.'/'.$billCode;
    }

    private function createBill($options)
    {
        $data = array_filter([
            ...$options,
            'userSecretKey' => $this->secretKey,
        ]);

        $response = $this->client->post('/index.php/api/createBill', [
            'form_params' => $data,
        ]);

        $response = $this->guzzleResponseFormat($response);

        return $response;
    }

    private function createCategory($name, $description): array
    {
        $data = array_filter([
            'userSecretKey' => $this->secretKey,
            'catname' => $name,
            'catdescription' => $description,
        ]);

        $response = $this->client->post('/index.php/api/createCategory', [
            'form_params' => $data,
        ]);

        $response = $this->guzzleResponseFormat($response);

        if (! isset($response['status']) || ! isset($response['CategoryCode'])) {
            throw new PaymentProcessingException(__('Something want wrong!'));
        }

        return $response;
    }

    private function setUp(PaymentMethod $paymentMethod)
    {
        $config = $paymentMethod->meta;
        $this->secretKey = $config['secret_key'] ?? '';

        if (! $this->secretKey) {
            throw new PaymentProcessingException(__('Something want wrong!'));
        }

        $this->toyyibpayUrl = $paymentMethod->is_test
            ? 'https://dev.toyyibpay.com'
            : 'https://toyyibpay.com';

        $this->client = new Client([
            'base_uri' => $this->toyyibpayUrl,
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'userSecretKey' => $this->secretKey,
            ],
        ]);
    }
}
