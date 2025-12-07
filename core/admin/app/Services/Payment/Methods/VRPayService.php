<?php

namespace App\Services\Payment\Methods;

use App\Exceptions\PaymentProcessingException;
use App\Models\PaymentMethod;
use App\Services\Payment\Payable;
use App\Services\Payment\Traits\PaymentServiceHelper;
use Illuminate\Http\Request;
use VRpay\Models\Request\Gateway;
use VRpay\VRpay;

class VRPayService extends AbstractPayment
{
    use PaymentServiceHelper;

    protected $vrpay;

    const VRPAY_CONFIRMED = 'confirmed';

    const VRPAY_WAITING = 'waiting';

    const VRPAY_FAILURE = 'failure';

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
        $transaction = $request->transaction;
        $pid = $transaction['referenceId'];
        $status = $transaction['status'];

        $payment = $this->getPaymentByPid($pid);

        if (! $payment) {
            throw new PaymentProcessingException(__('Payment not found'), code: 1);
        }

        $payment->gateway_id = $transaction->id;
        $payment->save();

        return match ($status) {
            $this::VRPAY_CONFIRMED => [
                'status' => self::SUCCESS,
                'payment' => $payment,
            ],
            $this::VRPAY_FAILURE => [
                'status' => self::FAILED,
                'payment' => $payment,
            ],
            default => throw new PaymentProcessingException(__('Payment status not found'), code: 1),
        };
    }

    public function handleSuccess(Request $request)
    {
        if (! $request->filled('pid')) {
            throw new PaymentProcessingException(__('Payment identifier id not found.'));
        }

        $pid = $request->pid;

        $this->setUp($this->getPaymentMethod('vrpay'));

        $payment = $this->getPaymentByPid($pid);

        $gatewayId = $payment->gateway_id;
        $gateway = new Gateway;
        $gateway->setId($gatewayId);

        try {
            $response = $this->vrpay->getOne($gateway);
        } catch (\VRpay\VRpayException $e) {
            throw new PaymentProcessingException($e->getMessage());
        }

        if ($response->getStatus() != $this::VRPAY_CONFIRMED) {
            throw new PaymentProcessingException(__('Payment is not successful.'));
        }

        $payment->gateway_id = $response->getId();
        $payment->save();

        return $pid;
    }

    public function handleFailed(Request $request)
    {
        if (! $request->filled('pid')) {
            throw new PaymentProcessingException(__('Payment identifier id not found.'));
        }

        $pid = $request->pid;

        $payment = $this->getPaymentByPid($pid);

        if (! $payment) {
            throw new PaymentProcessingException(__('Payment not found'), code: 1);
        }

        return $pid;
    }

    private function makePayment(Payable $payable, $rest)
    {
        if (! $this->vrpay) {
            throw new PaymentProcessingException(__('VRpay gateway not initialized'));
        }

        $user = auth('client')->user();

        $gateway = new Gateway;

        $gateway->setAmount($payable->getConvertedAmount() * 100);
        $gateway->setCurrency($payable->getCurrency());
        $gateway->setReferenceId($payable->getPid());

        $gateway->setSuccessRedirectUrl($this->getReturnUrl($payable->getMethod(), $payable->getPid(), 'success'));
        $gateway->setFailedRedirectUrl($this->getReturnUrl($payable->getMethod(), $payable->getPid(), 'failed'));
        $gateway->setPsp([]);
        $gateway->setPreAuthorization(false);
        $gateway->addField('title', $user->full_name);
        $gateway->addField('email', $user->email);

        try {
            $response = $this->vrpay->create($gateway);
        } catch (\VRpay\VRpayException $e) {
            throw new PaymentProcessingException($e->getMessage());
        }

        return [
            'payment_url' => $response->getLink(),
            'gateway_id' => $response->getId(),
        ];
    }

    private function setUp(PaymentMethod $paymentMethod)
    {
        $config = $paymentMethod->meta;
        $this->vrpay = new VRpay($config['instance'], $config['api_key']);
    }
}
