<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'customer_id',
        'subtotal',
        'discount_amount',
        'shipping_cost',
        'total_amount',
        'profit_amount',
        'status',
        'payment_status',
        'payment_method',
        'transaction_id',
        'payment_data',
        'fraud_checked',
        'is_fraudulent',
        'fraud_reason',
        'courier_tracking_id',
        'courier_synced',
        'courier_synced_at',
        'customer_name',
        'customer_phone',
        'customer_address',
        'customer_city',
        'customer_note',
        'admin_note',
    ];

    protected $casts = [
        'payment_data' => 'array',
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'profit_amount' => 'decimal:2',
        'fraud_checked' => 'boolean',
        'is_fraudulent' => 'boolean',
        'courier_synced' => 'boolean',
        'courier_synced_at' => 'datetime',
    ];

    // Relationships
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Generate unique order number
    public static function generateOrderNumber(): string
    {
        $date = now()->format('Ymd');
        $random = strtoupper(substr(uniqid(), -6));
        return "ORD-{$date}-{$random}";
    }

    // Mark as fraud
    public function markAsFraud($reason)
    {
        $this->update([
            'fraud_checked' => true,
            'is_fraudulent' => true,
            'fraud_reason' => $reason,
            'status' => 'cancelled'
        ]);

        // Notify admin via Telegram
        NotificationService::sendFraudAlert($this);
    }

    // Verify fraud (basic checks)
    public function checkFraud(): bool
    {
        $customer = $this->customer;
        
        // Check if customer is blocked
        if ($customer->isBlocked()) {
            $this->markAsFraud('Customer is blocked');
            return true;
        }

        // Check failed payment attempts
        if ($customer->failed_payment_attempts >= 3) {
            $this->markAsFraud('Multiple failed payment attempts');
            return true;
        }

        // Check for suspicious patterns (same address, different phones etc)
        // This can be expanded based on business logic

        $this->update(['fraud_checked' => true]);
        return false;
    }

    // Sync with Steadfast Courier
    public function syncWithCourier()
    {
        if ($this->courier_synced) {
            return $this->courier_tracking_id;
        }

        $courierService = new SteadfastCourierService();
        $result = $courierService->createOrder($this);

        if ($result['success']) {
            $this->update([
                'courier_tracking_id' => $result['tracking_id'],
                'courier_synced' => true,
                'courier_synced_at' => now()
            ]);
            return $result['tracking_id'];
        }

        return null;
    }

    // Send Telegram notification
    public function sendNotification($type = 'new_order')
    {
        NotificationService::sendOrderNotification($this, $type);
    }

    // Calculate profit
    public function calculateProfit()
    {
        $profit = 0;
        foreach ($this->items as $item) {
            $profit += $item->profit;
        }
        
        $this->update(['profit_amount' => $profit]);
        return $profit;
    }

    // Scopes
    public function scopeIncomplete($query)
    {
        return $query->where('status', 'incomplete');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'delivered');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }
}
