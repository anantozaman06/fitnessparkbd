<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    protected $telegramBotToken;
    protected $telegramChatId;

    public function __construct()
    {
        $this->telegramBotToken = config('services.telegram.bot_token');
        $this->telegramChatId = config('services.telegram.chat_id');
    }

    // Send Order Notification to Telegram
    public function sendOrderNotification($order, $type = 'new_order')
    {
        if (!$this->telegramBotToken || !$this->telegramChatId) {
            Log::warning('Telegram credentials not configured');
            return false;
        }

        $message = $this->formatOrderMessage($order, $type);

        try {
            $response = Http::post("https://api.telegram.org/bot{$this->telegramBotToken}/sendMessage", [
                'chat_id' => $this->telegramChatId,
                'text' => $message,
                'parse_mode' => 'HTML',
            ]);

            if ($response->successful()) {
                Log::info('Telegram notification sent', ['order_id' => $order->id]);
                return true;
            }

            Log::error('Telegram notification failed', ['response' => $response->body()]);
            return false;
        } catch (\Exception $e) {
            Log::error('Telegram notification exception', ['message' => $e->getMessage()]);
            return false;
        }
    }

    // Send Fraud Alert
    public function sendFraudAlert($order)
    {
        $message = "🚨 <b>FRAUD ALERT</b>\n\n";
        $message .= "Order: #{$order->order_number}\n";
        $message .= "Customer: {$order->customer_name}\n";
        $message .= "Phone: {$order->customer_phone}\n";
        $message .= "Amount: ৳{$order->total_amount}\n";
        $message .= "Reason: {$order->fraud_reason}\n";
        $message .= "Time: " . now()->format('M d, Y h:i A');

        try {
            Http::post("https://api.telegram.org/bot{$this->telegramBotToken}/sendMessage", [
                'chat_id' => $this->telegramChatId,
                'text' => $message,
                'parse_mode' => 'HTML',
            ]);
            return true;
        } catch (\Exception $e) {
            Log::error('Fraud alert failed', ['message' => $e->getMessage()]);
            return false;
        }
    }

    // Format Order Message
    protected function formatOrderMessage($order, $type)
    {
        $emoji = match($type) {
            'new_order' => '🛒',
            'confirmed' => '✅',
            'shipped' => '📦',
            'delivered' => '🎉',
            'cancelled' => '❌',
            default => '📋'
        };

        $statusText = match($type) {
            'new_order' => 'NEW ORDER',
            'confirmed' => 'ORDER CONFIRMED',
            'shipped' => 'ORDER SHIPPED',
            'delivered' => 'ORDER DELIVERED',
            'cancelled' => 'ORDER CANCELLED',
            default => 'ORDER UPDATE'
        };

        $message = "{$emoji} <b>{$statusText}</b>\n\n";
        $message .= "📝 <b>Order:</b> #{$order->order_number}\n";
        $message .= "👤 <b>Customer:</b> {$order->customer_name}\n";
        $message .= "📱 <b>Phone:</b> {$order->customer_phone}\n";
        $message .= "📍 <b>Address:</b> {$order->customer_address}\n";
        
        if ($order->customer_city) {
            $message .= "🏙️ <b>City:</b> {$order->customer_city}\n";
        }
        
        $message .= "\n💰 <b>Payment:</b> " . strtoupper($order->payment_method) . "\n";
        
        if ($order->transaction_id) {
            $message .= "🔖 <b>TrxID:</b> {$order->transaction_id}\n";
        }
        
        $message .= "💵 <b>Total:</b> ৳{$order->total_amount}\n";
        $message .= "📊 <b>Profit:</b> ৳{$order->profit_amount}\n";
        
        if ($order->courier_tracking_id) {
            $message .= "🚚 <b>Tracking:</b> {$order->courier_tracking_id}\n";
        }
        
        $message .= "\n⏰ <b>Time:</b> " . $order->created_at->format('M d, Y h:i A');

        // Add items summary
        if ($order->items->isNotEmpty()) {
            $message .= "\n\n📦 <b>Items:</b>\n";
            foreach ($order->items as $item) {
                $message .= "• {$item->product_name} (x{$item->quantity})\n";
            }
        }

        return $message;
    }

    // Send WhatsApp Message (via WhatsApp Business API or third-party service)
    public function sendWhatsAppMessage($phone, $message)
    {
        // Implementation depends on your WhatsApp provider
        // Example using Twilio or Meta WhatsApp Business API
        
        $normalizedPhone = $this->normalizePhoneNumber($phone);
        
        try {
            // Example with a generic webhook
            $response = Http::post(config('services.whatsapp.webhook_url'), [
                'to' => $normalizedPhone,
                'message' => $message,
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('WhatsApp message failed', ['message' => $e->getMessage()]);
            return false;
        }
    }

    // Send Order Confirmation via WhatsApp
    public function sendOrderConfirmationWhatsApp($order)
    {
        $message = "ধন্যবাদ {$order->customer_name}!\n\n";
        $message .= "আপনার অর্ডার সফলভাবে নেওয়া হয়েছে।\n\n";
        $message .= "অর্ডার নম্বর: #{$order->order_number}\n";
        $message .= "মোট বিল: ৳{$order->total_amount}\n";
        $message .= "পেমেন্ট পদ্ধতি: " . strtoupper($order->payment_method) . "\n\n";
        
        if ($order->courier_tracking_id) {
            $message .= "কুরিয়ার ট্র্যাকিং: {$order->courier_tracking_id}\n\n";
        }
        
        $message .= "যেকোনো প্রয়োজনে আমাদের সাথে যোগাযোগ করুন।";

        return $this->sendWhatsAppMessage($order->customer_phone, $message);
    }

    // Normalize Phone Number for WhatsApp
    protected function normalizePhoneNumber($phone)
    {
        $phone = preg_replace('/[\s\-+]/', '', $phone);
        
        if (strpos($phone, '88') === 0) {
            return "+{$phone}";
        } elseif (strpos($phone, '01') === 0) {
            return "+88{$phone}";
        }
        
        return "+88{$phone}";
    }
}
