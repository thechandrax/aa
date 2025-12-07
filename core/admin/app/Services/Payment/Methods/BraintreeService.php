<?php

namespace App\Services\Payment\Methods;

use App\Exceptions\PaymentProcessingException;
use App\Models\PaymentMethod;
use App\Services\Payment\Payable;
use App\Services\Payment\Traits\PaymentServiceHelper;
use Braintree\Transaction;
use Braintree\TransactionSearch;
use Illuminate\Http\Request;

class BraintreeService extends AbstractPayment
{
    use PaymentServiceHelper;

    private $publicKey;

    private $gateway;

    private $authorization;

    public function pay(Payable $payable, $rest = [])
    {
        $this->setUp($payable->getMethod());

        $response = $this->makePayment($payable);

        $payment = $this->createPayment($payable);

        return [
            'payment' => $payment,
            'response' => [
                ...$response,
            ],
        ];
    }

    public function handleSuccess(Request $request)
    {
        if (! $request->filled('pid', 'token', 'deviceData')) {
            throw new PaymentProcessingException('Invalid request');
        }

        $this->setUp($this->getPaymentMethod('braintree'));

        $pid = $request->pid;
        $nonce = $request->token;
        $deviceData = $request->deviceData;

        $payment = $this->getPaymentByPid($pid);
        $response = $this->gateway->transaction()->sale([
            'amount' => number_format($payment->convertedAmount, 2, '.', ''),
            'paymentMethodNonce' => $nonce,
            'deviceData' => $deviceData,
            'options' => ['submitForSettlement' => true],
        ]);
        
        if (! $response->success) {
            throw new PaymentProcessingException($response->message);
        }

        $payment->update([
            'gateway_id' => $response->transaction->id,
        ]);

        return $payment->payment_identifier;
    }

    public function handleFailed(Request $request)
    {
        throw new PaymentProcessingException('Payment failed');
    }

    public function handleWebhook(Request $request)
    {
        if (! $request->filled('bt_signature', 'bt_payload')) {
            throw new PaymentProcessingException('Invalid request');
        }

        if (! $this->gateway) {
            $this->setUp($this->getPaymentMethod('braintree'));
        }

        $signature = $request->bt_signature;
        $payload = $request->bt_payload;

        $webhookNotification = $this->gateway->webhookNotification()->parse($signature, $payload);

        $kind = $webhookNotification->kind;

        $merchantId = $webhookNotification->sourceMerchantId;

        $transactions = $this->gateway->transaction()->search([TransactionSearch::customerId()->is($merchantId)]);

        if ($transactions->maximumCount() === 0) {
            throw new PaymentProcessingException('No transactions found', code: 1);
        }

        return match ($kind) {
            Transaction::SETTLED => [
                'status' => self::SUCCESS,
                'payment' => $this->getPaymentByPid($merchantId),
            ],
            Transaction::SETTLEMENT_CONFIRMED => [
                'status' => self::SUCCESS,
                'payment' => $this->getPaymentByPid($merchantId),
            ],
            default => throw new PaymentProcessingException('Invalid transaction'),
        };
    }

    private function makePayment(Payable $payable)
    {
        return [
            'gateway' => $payable->getMethod()->slug,
            'pid' => $payable->getPid(),
            'params' => [
                'publicKey' => $this->publicKey,
                'authorization' => $this->authorization,
                'return_url' => $this->getReturnUrl($payable->getMethod(), $payable->getPid(), 'success'),
            ],
        ];
    }

    public function setUp(PaymentMethod $paymentMethod)
    {
        $config = $paymentMethod->meta;

        $this->gateway = new \Braintree\Gateway([
            'environment' => $paymentMethod->is_test ? 'sandbox' : 'production',
            'merchantId' => $config['merchant_id'],
            'publicKey' => $config['public_key'],
            'privateKey' => $config['private_key'],
        ]);

        $this->publicKey = $config['public_key'];
        $this->authorization = $config['authorization'];
    }
}
