<?php

namespace App\Services\Payment\Helpers;

class PayUHelper
{
    protected $merchantKey;

    protected $salt;

    public $baseUrl;

    public function __construct($merchantKey, $salt, $mode)
    {
        $this->merchantKey = $merchantKey;
        $this->salt = $salt;
        $this->baseUrl = $mode === 'production' ? 'https://secure.payu.in/_payment' : 'https://test.payu.in/_payment';
    }

    public function initiatePayment($data)
    {
        $data['key'] = $this->merchantKey;
        $data['hash'] = $this->generateHash($data);

        return $data;
    }

    protected function generateHash($data)
    {
        $hashString = $this->merchantKey.'|'.$data['txnid'].'|'.$data['amount'].'|'.$data['productinfo'].'|'.$data['firstname'].'|'.$data['email'].'|||||||||||'.$this->salt;

        return hash('sha512', $hashString);
    }

    public function verifyRequest($data)
    {
        $hashString = $this->salt.'|'.$data['status'].'|||||||||||'.$data['email'].'|'.$data['firstname'].'|'.$data['productinfo'].'|'.$data['amount'].'|'.$data['txnid'].'|'.$this->merchantKey;
        $hash = hash('sha512', $hashString);

        return $hash === $data['hash'];
    }
}
