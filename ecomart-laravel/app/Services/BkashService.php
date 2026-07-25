<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BkashService
{
    protected $baseUrl;
    protected $appKey;
    protected $appSecret;
    protected $username;
    protected $password;
    protected $token;

    public function __construct()
    {
        $this->baseUrl = config('services.bkash.base_url');
        $this->appKey = config('services.bkash.app_key');
        $this->appSecret = config('services.bkash.app_secret');
        $this->username = config('services.bkash.username');
        $this->password = config('services.bkash.password');
    }

    // Get Authorization Token
    public function getToken()
    {
        if ($this->token) {
            return $this->token;
        }

        try {
            $response = Http::withHeaders([
                'username' => $this->username,
                'password' => $this->password,
            ])->post("{$this->baseUrl}/tokenized/authorize/token", [
                'app_key' => $this->appKey,
                'app_secret' => $this->appSecret,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $this->token = $data['id_token'];
                return $this->token;
            }

            Log::error('bKash Token Error', ['response' => $response->body()]);
            return null;
        } catch (\Exception $e) {
            Log::error('bkash Token Exception', ['message' => $e->getMessage()]);
            return null;
        }
    }

    // Create Payment
    public function createPayment($amount, $orderNumber, $callbackUrl)
    {
        $token = $this->getToken();
        
        if (!$token) {
            return ['success' => false, 'message' => 'Failed to get bKash token'];
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
                'X-App-Key' => $this->appKey,
                'Content-Type' => 'application/json',
            ])->post("{$this->baseUrl}/tokenized/checkout/create", [
                'mode' => '0011',
                'payerReference' => $orderNumber,
                'callbackURL' => $callbackUrl,
                'amount' => $amount,
                'currency' => 'BDT',
                'intent' => 'sale',
                'merchantInvoiceNumber' => $orderNumber,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'success' => true,
                    'bkash_url' => $data['bkashURL'],
                    'payment_id' => $data['paymentID'] ?? null,
                ];
            }

            Log::error('bKash Create Payment Error', ['response' => $response->body()]);
            return ['success' => false, 'message' => 'Payment creation failed'];
        } catch (\Exception $e) {
            Log::error('bKash Create Payment Exception', ['message' => $e->getMessage()]);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    // Execute Payment (after callback)
    public function executePayment($paymentId)
    {
        $token = $this->getToken();
        
        if (!$token) {
            return ['success' => false, 'message' => 'Failed to get bKash token'];
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
                'X-App-Key' => $this->appKey,
                'Content-Type' => 'application/json',
            ])->post("{$this->baseUrl}/tokenized/checkout/execute/{$paymentId}");

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['transactionStatus']) && $data['transactionStatus'] === 'Completed') {
                    return [
                        'success' => true,
                        'transaction_id' => $data['trxID'] ?? null,
                        'amount' => $data['amount'] ?? null,
                        'payment_data' => $data,
                    ];
                }
            }

            Log::error('bKash Execute Payment Error', ['response' => $response->body()]);
            return ['success' => false, 'message' => 'Payment execution failed'];
        } catch (\Exception $e) {
            Log::error('bKash Execute Payment Exception', ['message' => $e->getMessage()]);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    // Query Payment Status
    public function queryPayment($paymentId)
    {
        $token = $this->getToken();
        
        if (!$token) {
            return ['success' => false, 'message' => 'Failed to get bKash token'];
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
                'X-App-Key' => $this->appKey,
                'Content-Type' => 'application/json',
            ])->get("{$this->baseUrl}/tokenized/checkout/status/{$paymentId}");

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            return ['success' => false, 'message' => 'Query failed'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}
