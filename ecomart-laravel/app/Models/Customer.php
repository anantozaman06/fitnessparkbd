<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'password',
        'address',
        'city',
        'zip_code',
        'is_blocked',
        'total_orders',
        'total_spent',
        'failed_payment_attempts',
        'last_order_date',
    ];

    protected $casts = [
        'is_blocked' => 'boolean',
        'total_spent' => 'decimal:2',
        'last_order_date' => 'datetime',
        'password' => 'hashed',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relationships
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function incompleteOrders(): HasMany
    {
        return $this->hasMany(IncompleteOrder::class);
    }

    // Check if customer is blocked
    public function isBlocked(): bool
    {
        return $this->is_blocked || $this->blockedPhones()->exists();
    }

    public function blockedPhones(): HasMany
    {
        return $this->hasMany(BlockedPhone::class, 'phone', 'phone');
    }

    // Fraud Detection Helper
    public function markFraudAttempt()
    {
        $this->increment('failed_payment_attempts');
        
        // Auto-block after 5 failed attempts
        if ($this->failed_payment_attempts >= 5) {
            $this->update(['is_blocked' => true]);
        }
    }

    public function resetFraudAttempts()
    {
        $this->update(['failed_payment_attempts' => 0]);
    }

    // Update statistics after order
    public function updateStats($amount)
    {
        $this->increment('total_orders');
        $this->increment('total_spent', $amount);
        $this->update(['last_order_date' => now()]);
    }

    // Validate Bangladesh Phone Number
    public static function validateBangladeshPhone($phone): bool
    {
        // Remove spaces and dashes
        $phone = preg_replace('/[\s\-]/', '', $phone);
        
        // Check patterns: +8801XXXXXXXXX, 8801XXXXXXXXX, 01XXXXXXXXX
        $pattern = '/^(?:\+88|88)?01[3-9]\d{8}$/';
        
        return (bool) preg_match($pattern, $phone);
    }

    public static function normalizePhone($phone): string
    {
        $phone = preg_replace('/[\s\-]/', '', $phone);
        
        // Convert to standard format (01XXXXXXXXX)
        if (strpos($phone, '+88') === 0) {
            $phone = substr($phone, 3);
        } elseif (strpos($phone, '88') === 0) {
            $phone = substr($phone, 2);
        }
        
        return $phone;
    }
}
