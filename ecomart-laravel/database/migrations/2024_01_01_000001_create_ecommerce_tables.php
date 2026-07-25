<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Categories Table
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('categories')->onDelete('set null');
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Products Table
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('short_description')->nullable();
            $table->longText('description');
            $table->decimal('price', 12, 2);
            $table->decimal('cost_price', 12, 2)->default(0); // For profit calculation
            $table->decimal('discount_price', 12, 2)->nullable();
            $table->integer('stock_quantity')->default(0);
            $table->integer('min_order_qty')->default(1);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(true);
            $table->json('images')->nullable(); // Multiple images
            $table->json('attributes')->nullable(); // Size, Color etc
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            
            // SEO Fields
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();
            
            $table->timestamps();
        });

        // Customers Table (Extended user functionality)
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone')->unique();
            $table->string('email')->nullable();
            $table->string('password')->nullable(); // Nullable for guest checkout
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('zip_code')->nullable();
            $table->boolean('is_blocked')->default(false); // Block Customer System
            $table->integer('total_orders')->default(0);
            $table->decimal('total_spent', 12, 2)->default(0);
            $table->integer('failed_payment_attempts')->default(0); // Fraud detection
            $table->timestamp('last_order_date')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        // Orders Table
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique(); // Human readable ID
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->decimal('subtotal', 12, 2);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('shipping_cost', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);
            $table->decimal('profit_amount', 12, 2)->default(0); // Calculated profit
            
            // Status Management
            $table->enum('status', ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded', 'incomplete'])->default('pending');
            $table->enum('payment_status', ['unpaid', 'partial', 'paid', 'failed'])->default('unpaid');
            
            // Payment Info
            $table->enum('payment_method', ['cod', 'bkash', 'nagad', 'rocket'])->default('cod');
            $table->string('transaction_id')->nullable(); // bKash/Nagad TrxID
            $table->json('payment_data')->nullable(); // Store full payment response
            
            // Fraud & Verification
            $table->boolean('fraud_checked')->default(false);
            $table->boolean('is_fraudulent')->default(false);
            $table->string('fraud_reason')->nullable();
            
            // Courier Integration (Steadfast)
            $table->string('courier_tracking_id')->nullable();
            $table->boolean('courier_synced')->default(false);
            $table->timestamp('courier_synced_at')->nullable();
            
            // Customer Info Snapshot
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->text('customer_address');
            $table->string('customer_city')->nullable();
            
            // Notes
            $table->text('customer_note')->nullable();
            $table->text('admin_note')->nullable();
            
            $table->timestamps();
        });

        // Order Items
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('product_name');
            $table->integer('quantity');
            $table->decimal('unit_price', 12, 2);
            $table->decimal('cost_price', 12, 2)->default(0);
            $table->decimal('profit', 12, 2)->default(0);
            $table->json('product_options')->nullable(); // Selected variants
            $table->timestamps();
        });

        // Incomplete Orders (Abandoned Cart Detection)
        Schema::create('incomplete_orders', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->index();
            $table->foreignId('customer_id')->nullable()->constrained()->onDelete('cascade');
            $table->json('cart_items');
            $table->decimal('cart_total', 12, 2);
            $table->string('customer_phone')->nullable();
            $table->string('customer_name')->nullable();
            $table->boolean('reminder_sent')->default(false);
            $table->timestamps();
        });

        // Blocked Phones List
        Schema::create('blocked_phones', function (Blueprint $table) {
            $table->id();
            $table->string('phone')->unique();
            $table->string('reason')->nullable();
            $table->foreignId('blocked_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });

        // Analytics Cache Table
        Schema::create('analytics_cache', function (Blueprint $table) {
            $table->id();
            $table->string('metric_name')->index();
            $table->json('data');
            $table->date('record_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('analytics_cache');
        Schema::dropIfExists('blocked_phones');
        Schema::dropIfExists('incomplete_orders');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
    }
};
