<?php

namespace App\Services\Payment\Methods;

use App\Exceptions\PaymentProcessingException;
use App\Models\PaymentMethod;
use App\Services\Payment\Payable;
use App\Services\Payment\Traits\PaymentServiceHelper;
use GoCardlessPro\Webhook;
use Illuminate\Http\Request;

class GoCardlessService extends AbstractPayment
{
    use PaymentServiceHelper;

    private $client;

    private $webhook_endpoint_secret;

    const GOCARDLESS_FULFILLED = 'fulfilled';

    const GOCARDLESS_PENDING = 'pending';

    const GOCARDLESS_FAILED = 'failed';

    const GOCARDLESS_CONFIRMED = 'confirmed';

    const GOCARDLESS_SUBMITTED = 'submitted';

    public function pay(Payable $payable, ?array $rest = [])
    {
        $this->setUp($payable->getMethod());

        $response = $this->makePayment($payable, $rest);

        $payment = $this->createPayment($payable, $response['id']);

        return [
            'payment' => $payment,
            'response' => [
                'payment_url' => $response['link'],
            ],
        ];
    }

    private function makePayment(Payable $payable, $rest)
    {

        $billingRequest = $this->client->billingRequests()->create([
            'params' => [
                'payment_request' => [
                    'description' => 'Payment for '.config('app.name'),
                    'amount' => intval($payable->getConvertedAmount() * 100),
                    'currency' => $payable->getCurrency(),
                    'metadata' => [
                        'pid' => $payable->getPid(),
                    ],
                ],
                'mandate_request' => [
                    'scheme' => 'ach',
                    'consent_type' => 'one_off',
                ],
            ],
        ]);

        $billingRequestFlow = $this->client->billingRequestFlows()->create([
            'params' => [
                'redirect_uri' => $this->getReturnUrl($payable->getMethod(), $payable->getPid(), 'success'),
                'exit_uri' => $this->getReturnUrl($payable->getMethod(), $payable->getPid(), 'failed'),
                'links' => [
                    'billing_request' => $billingRequest->id,
                ],
            ],
        ]);

        return [
            'link' => $billingRequestFlow->authorisation_url,
            'id' => $billingRequest->id,
        ];
    }

    public function handleWebhook(Request $request)
    {
        $request_body = file_get_contents('php://input');

        $headers = getallheaders();
        $signature_header = $headers['Webhook-Signature'];

        try {
            $events = Webhook::parse($request_body, $signature_header, $this->getConfig('gocardless', 'webhook_endpoint_secret'));

            $paymentEvent = null;

            foreach ($events as $event) {
                if ($event->resource_type == 'payments') {
                    $paymentEvent = $event;
                }
            }

            if (! $paymentEvent) {
                throw new PaymentProcessingException('Event not found');
            }
        } catch (\Exception $e) {
            throw new PaymentProcessingException('Invalid signature');
        }

        if (! in_array($paymentEvent->action, [$this::GOCARDLESS_CONFIRMED, $this::GOCARDLESS_FAILED, $this::GOCARDLESS_SUBMITTED])) {
            throw new PaymentProcessingException('Invalid action');
        }

        $pid = $paymentEvent->resource_metadata->pid;

        if ($paymentEvent->action == $this::GOCARDLESS_FAILED) {
            throw new PaymentProcessingException('Payment failed');
        }

        if ($paymentEvent->action != $this::GOCARDLESS_CONFIRMED) {
            throw new PaymentProcessingException('Webhook not confirmed');
        }

        return $pid;
    }

    public function handleSuccess(Request $request)
    {
        if (! $request->filled('pid')) {
            throw new PaymentProcessingException(__('Payment is not successful.'));
        }

        $pid = $request->pid;

        $payment = $this->getPaymentByPid($pid);

        if (! $payment) {
            throw new PaymentProcessingException('Payment not found');
        }

        $this->setUp($payment->paymentMethod);

        $billingId = $payment->gateway_id;

        $response = $this->client->billingRequests()->get($billingId);
        $paymentRequestId = $response->payment_request->links->payment;
        $transaction = $this->client->payments()->get($paymentRequestId);

        return match ($transaction->status) {
            $this::GOCARDLESS_CONFIRMED => [
                'status' => self::SUCCESS,
                'payment' => $payment,
            ],
            $this::GOCARDLESS_FAILED => [
                'status' => self::FAILED,
                'payment' => $payment,
            ],
            default => throw new PaymentProcessingException(__('Payment status not found'), code: 1),
        };

    }

    public function handleFailed(Request $request)
    {
        if (! $request->filled('pid')) {
            throw new PaymentProcessingException(__('Payment is not successful.'));
        }

        $pid = $request->pid;

        $payment = $this->getPaymentByPid($pid);

        if (! $payment) {
            throw new PaymentProcessingException('Payment not found');
        }

        return $payment->payment_identifier;
    }

    private function setUp(PaymentMethod $paymentMethod)
    {
        $config = $paymentMethod->meta;

        $env = $paymentMethod->is_test ? 'sandbox' : 'live';
        $this->webhook_endpoint_secret = $config['webhook_secret'];

        $this->client = new \GoCardlessPro\Client([
            'access_token' => $config['access_token'],
            'environment' => $env,
        ]);
    }
}
