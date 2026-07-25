<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $paymentConfig = [
            'bkash' => [
                'enabled' => config('services.bkash.enabled'),
                'app_key' => config('services.bkash.app_key'),
                'app_secret' => config('services.bkash.app_secret'),
                'username' => config('services.bkash.username'),
                'password' => config('services.bkash.password'),
            ],
            'nogotpay' => [
                'enabled' => config('services.nogotpay.enabled'),
                'store_id' => config('services.nogotpay.store_id'),
                'store_passwd' => config('services.nogotpay.store_passwd'),
            ]
        ];
        
        return view('admin.payments.index', compact('paymentConfig'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'gateway' => 'required|in:bkash,nogotpay',
            'enabled' => 'boolean',
            'app_key' => 'nullable|string',
            'app_secret' => 'nullable|string',
            'username' => 'nullable|string',
            'password' => 'nullable|string',
            'store_id' => 'nullable|string',
            'store_passwd' => 'nullable|string',
        ]);
        
        // Update .env file or database configuration
        // This is a simplified version - in production, use encrypted database storage
        
        $configKey = "services.{$validated['gateway']}";
        
        if (isset($validated['enabled'])) {
            config(["{$configKey}.enabled" => $validated['enabled']]);
        }
        
        foreach (['app_key', 'app_secret', 'username', 'password', 'store_id', 'store_passwd'] as $key) {
            if (isset($validated[$key])) {
                config(["{$configKey}.{$key}" => $validated[$key]]);
            }
        }
        
        return back()->with('success', 'Payment gateway configuration updated!');
    }
}
