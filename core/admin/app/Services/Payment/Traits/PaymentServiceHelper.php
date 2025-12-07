<?php

namespace App\Services\Payment\Traits;

use App\Exceptions\PaymentProcessingException;
use App\Models\Payment;
use App\Models\PaymentMethod;

trait PaymentServiceHelper
{
    /**
     * Get payment method configuration
     *
     * @param  string  $slug
     * @param  string|null  $key
     * @return string|array|null
     */
    public function getConfig($slug, $key = null)
    {
        static $paymentMethods = [];

        if (! isset($paymentMethods[$slug])) {
            $paymentMethods[$slug] = PaymentMethod::where('slug', $slug)->first();
        }

        if (! $paymentMethods[$slug] || ! $paymentMethods[$slug]->meta) {
            return null;
        }

        if ($key && isset($paymentMethods[$slug]->meta[$key])) {
            return $paymentMethods[$slug]->meta[$key];
        }

        return $paymentMethods[$slug]->meta;
    }

    /**
     * Get payment method by slug
     *
     * @param  string  $slug
     */
    public function getPaymentMethod($slug): ?PaymentMethod
    {
        return PaymentMethod::where('slug', $slug)->first();
    }

    /**
     * Get payment by payment identifier
     *
     * @param  string  $pid
     * @return \App\Models\Payment
     *
     * @throws PaymentProcessingException
     */
    public function getPaymentByPid($pid)
    {
        $payment = Payment::where('payment_identifier', $pid)->first();

        if (! $payment) {
            throw new PaymentProcessingException('Payment not found');
        }

        return $payment;
    }

    /**
     * Get payment by gateway id
     *
     * @return \App\Models\Payment
     *
     * @throws PaymentProcessingException
     */
    public function getPaymentByGatewayId(string $gatewayId)
    {
        $payment = Payment::where('gateway_id', $gatewayId)->first();

        if (! $payment) {
            throw new PaymentProcessingException('Payment not found');
        }

        return $payment;
    }

    /**
     * Get payment by session id
     *
     * @param  string  $sessionId
     * @return \App\Models\Payment
     *
     * @throws PaymentProcessingException
     */
    public function getPaymentBySessionId($sessionId)
    {
        return $this->getPaymentByGatewayId($sessionId);
    }

    public function guzzleResponseFormat($response): array
    {
        return json_decode($response->getBody()->getContents(), true);
    }
}
