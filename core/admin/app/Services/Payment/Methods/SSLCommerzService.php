<?php

namespace App\Services\Payment\Methods;

use App\Exceptions\PaymentProcessingException;
use App\Models\PaymentMethod;
use App\Services\Payment\Libraries\SSLCommerz\SslCommerzNotification;
use App\Services\Payment\Payable;
use App\Services\Payment\Traits\PaymentServiceHelper;
use Illuminate\Http\Request;

class SSLCommerzService extends AbstractPayment
{
    use PaymentServiceHelper;

    private $sslc = null;

    public function pay(Payable $payable, ?array $rest = [])
    {
        $this->setUp($payable->getMethod());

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
        if (! $request->input('tran_id')) {
            throw new PaymentProcessingException('Invalid request');
        }

        $tran_id = $request->input('tran_id');

        $payment = $this->getPaymentByPid($tran_id);

        $this->setUp($this->getPaymentMethod('sslcommerz'));

        $validation = $this->sslc->orderValidate($request->all(), $tran_id, $payment->payable, $payment->currency);

        if (! $validation) {
            throw new PaymentProcessingException('Invalid request');
        }

        // check the transaction status
        return match ($request->input('status')) {
            'VALID' => [
                'status' => self::SUCCESS,
                'payment' => $payment,
            ],
            'CANCELLED' => [
                'status' => self::CANCELLED,
                'payment' => $payment,
            ],
            'FAILED' => [
                'status' => self::FAILED,
                'payment' => $payment,
            ],
            default => throw new PaymentProcessingException('Invalid request', code: 1),
        };
    }

    public function handleSuccess(Request $request)
    {
        if (! $request->filled(['tran_id', 'amount', 'currency'])) {
            throw new PaymentProcessingException('Invalid request');
        }

        $tran_id = $request->input('tran_id');
        $amount = $request->input('amount');
        $currency = $request->input('currency');

        $payment = $this->getPaymentByPid($tran_id);

        $this->setUp($this->getPaymentMethod('sslcommerz'));

        $validation = $this->sslc->orderValidate($request->all(), $tran_id, $amount, $currency);

        if (! $validation) {
            throw new PaymentProcessingException('Invalid request');
        }

        return $payment->payment_identifier;
    }

    public function handleFailed(Request $request)
    {
        if (! $request->filled('tran_id')) {
            throw new PaymentProcessingException('Invalid request');
        }

        $tran_id = $request->input('tran_id');

        $payment = $this->getPaymentByPid($tran_id);

        return $payment->payment_identifier;
    }

    private function makePayment(Payable $payable, $rest)
    {
        $data = [];
        $data['total_amount'] = $payable->getConvertedAmount();
        $data['currency'] = $payable->getCurrency();
        $data['tran_id'] = $payable->getPid();

        $user = auth('client')->user();

        $data['cus_name'] = $user->full_name;
        $data['cus_email'] = $user->email;
        $data['cus_phone'] = $user->phone;

        $data['shipping_method'] = 'NO';
        $data['product_name'] = 'Computer';
        $data['product_category'] = 'Deposit';
        $data['product_profile'] = 'general';

        $data['pid'] = $payable->getPid();

        $response = $this->sslc->makePayment($data, 'hosted');

        return [
            'url' => $response['GatewayPageURL'],
        ];
    }

    private function setUp(PaymentMethod $paymentMethod)
    {
        $config = $paymentMethod->meta;

        $this->sslc = new SslCommerzNotification(
            $config['store_id'],
            $config['store_password'],
            $paymentMethod->is_test
        );

        $this->sslc->setSuccessUrl($this->getReturnUrl($paymentMethod, null, 'success'));
        $this->sslc->setFailedUrl($this->getReturnUrl($paymentMethod, null, 'failed'));
        $this->sslc->setCancelUrl($this->getReturnUrl($paymentMethod, null, 'cancel'));
        $this->sslc->setIpnUrl($this->getWebhookUrl($paymentMethod));
    }
}
