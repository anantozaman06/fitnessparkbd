<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NagadService
{
    protected $baseUrl;
    protected $merchantId;
    protected $merchantPassword;
    protected $publicKey;
    protected $privateKey;

    public function __construct()
    {
        $this->baseUrl = config('services.nagad.base_url');
        $this->merchantId = config('services.nagad.merchant_id');
        $this->merchantPassword = config('services.nagad.merchant_password');
        $this->publicKey = resource_path('nagad/public.key');
        $this->privateKey = resource_path('nagad/private.key');
    }

    // Generate Signature
    protected function generateSignature($data)
    {
        $privateKey = file_get_contents($this->privateKey);
        openssl_sign($data, $signature, $privateKey, OPENSSL_ALGO_SHA256);
        return base64_encode($signature);
    }

    // Verify Signature
    protected function verifySignature($data, $signature)
    {
        $publicKey = file_get_contents($this->publicKey);
        $signature = base64_decode($signature);
        return openssl_verify($data, $signature, $publicKey, OPENSSL_ALGO_SHA256) === 1;
    }

    // Create Payment
    public function createPayment($amount, $orderNumber, $callbackUrl, $customerPhone)
    {
        try {
            $timestamp = now()->format('YmdHis');
            $referenceId = uniqid('NAGAD_');
            
            $payload = [
                'payerMsisdn' => $customerPhone,
                'currency' => '050', // BDT
                'amount' => $amount,
                'orderId' => $orderNumber,
                'challengeType' => '01',
                'callbackUrl' => $callbackUrl,
            ];

            $sensitiveData = json_encode($payload);
            $signature = $this->generateSignature($sensitiveData);

            $response = Http::withHeaders([
                'X-KM-Api-Version' => 'v-0.2.0',
                'X-KM-Client-Type' => 'WEB',
                'Content-Type' => 'application/json',
            ])->post("{$this->baseUrl}/api/dfs/check-out", [
                'payerMsisdn' => $customerPhone,
                'checkoutType' => 'billing',
                'amount' => $amount,
                'currency' => '050',
                'orderId' => $orderNumber,
                'challengeType' => '01',
                'callbackUrl' => $callbackUrl,
                'sensitiveData' => $sensitiveData,
                'signature' => $signature,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['sensitiveData']) && isset($data['signature'])) {
                    // Decrypt sensitive data if needed
                    return [
                        'success' => true,
                        'payment_reference' => $data['paymentReference'] ?? $referenceId,
                        'sensitive_data' => $data['sensitiveData'],
                        'signature' => $data['signature'],
                    ];
                }
            }

            Log::error('Nagad Create Payment Error', ['response' => $response->body()]);
            return ['success' => false, 'message' => 'Payment creation failed'];
        } catch (\Exception $e) {
            Log::error('Nagad Create Payment Exception', ['message' => $e->getMessage()]);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    // Execute Payment
    public function executePayment($paymentReference, $otp = null)
    {
        try {
            // Implementation depends on Nagad's specific flow
            // This is a simplified version
            
            $response = Http::withHeaders([
                'X-KM-Api-Version' => 'v-0.2.0',
                'X-KM-Client-Type' => 'WEB',
                'Content-Type' => 'application/json',
            ])->post("{$this->baseUrl}/api/dfs/complete/{$paymentReference}", [
                'otp' => $otp,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['status']) && $data['status'] === 'SUCCESS') {
                    return [
                        'success' => true,
                        'transaction_id' => $data['trxID'] ?? null,
                        'payment_data' => $data,
                    ];
                }
            }

            return ['success' => false, 'message' => 'Payment execution failed'];
        } catch (\Exception $e) {
            Log::error('Nagad Execute Payment Exception', ['message' => $e->getMessage()]);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    // Query Payment
    public function queryPayment($orderId)
    {
        try {
            $response = Http::withHeaders([
                'X-KM-Api-Version' => 'v-0.2.0',
                'X-KM-Client-Type' => 'WEB',
                'Content-Type' => 'application/json',
            ])->get("{$this->baseUrl}/api/dfs/status/{$orderId}");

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
