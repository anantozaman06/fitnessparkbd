<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SteadfastCourierService
{
    protected $apiKey;
    protected $apiSecret;
    protected $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.steadfast.api_key');
        $this->apiSecret = config('services.steadfast.api_secret');
        $this->baseUrl = config('services.steadfast.base_url', 'https://api.steadfastcourier.com');
    }

    // Create Delivery Order
    public function createOrder($order)
    {
        try {
            $response = Http::withHeaders([
                'api-key' => $this->apiKey,
                'api-secret' => $this->apiSecret,
                'Content-Type' => 'application/json',
            ])->post("{$this->baseUrl}/v1/delivery/create", [
                'receiver_name' => $order->customer_name,
                'receiver_phone' => $order->customer_phone,
                'receiver_address' => $order->customer_address,
                'receiver_city' => $order->customer_city ?? 'Dhaka',
                'item_description' => 'E-commerce Product',
                'item_type' => 1, // Parcel
                'amount_to_collect' => $order->total_amount, // COD amount
                'tracking_id' => $order->order_number,
                'merchant_order_id' => $order->id,
                'delivery_type' => 1, // Regular
                'warehouse_id' => 1, // Default warehouse
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['status']) && $data['status'] === 'success') {
                    return [
                        'success' => true,
                        'tracking_id' => $data['data']['tracking_id'] ?? null,
                        'delivery_id' => $data['data']['id'] ?? null,
                        'raw_response' => $data,
                    ];
                }
            }

            Log::error('Steadfast Create Order Error', [
                'response' => $response->body(),
                'order_id' => $order->id
            ]);
            
            return ['success' => false, 'message' => 'Failed to create courier order'];
        } catch (\Exception $e) {
            Log::error('Steadfast Create Order Exception', ['message' => $e->getMessage()]);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    // Track Delivery
    public function trackDelivery($trackingId)
    {
        try {
            $response = Http::withHeaders([
                'api-key' => $this->apiKey,
                'api-secret' => $this->apiSecret,
                'Content-Type' => 'application/json',
            ])->get("{$this->baseUrl}/v1/delivery/status/{$trackingId}");

            if ($response->successful()) {
                $data = $response->json();
                
                return [
                    'success' => true,
                    'status' => $data['data']['current_status'] ?? 'unknown',
                    'history' => $data['data']['delivery_history'] ?? [],
                    'raw_response' => $data,
                ];
            }

            return ['success' => false, 'message' => 'Tracking failed'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    // Cancel Delivery
    public function cancelDelivery($trackingId)
    {
        try {
            $response = Http::withHeaders([
                'api-key' => $this->apiKey,
                'api-secret' => $this->apiSecret,
                'Content-Type' => 'application/json',
            ])->post("{$this->baseUrl}/v1/delivery/cancel", [
                'tracking_id' => $trackingId,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['status']) && $data['status'] === 'success') {
                    return ['success' => true, 'message' => 'Delivery cancelled'];
                }
            }

            return ['success' => false, 'message' => 'Cancellation failed'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    // Get Cities
    public function getCities()
    {
        try {
            $response = Http::withHeaders([
                'api-key' => $this->apiKey,
                'api-secret' => $this->apiSecret,
            ])->get("{$this->baseUrl}/v1/zone/cities");

            if ($response->successful()) {
                return [
                    'success' => true,
                    'cities' => $response->json()['data'] ?? [],
                ];
            }

            return ['success' => false, 'message' => 'Failed to fetch cities'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}
