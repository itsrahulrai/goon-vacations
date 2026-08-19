<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 30)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->nullableMorphs('bookable');            // Package | Cruise
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone', 20);
            $table->date('travel_date')->nullable();
            $table->unsignedSmallInteger('adults')->default(1);
            $table->unsignedSmallInteger('children')->default(0);
            $table->unsignedSmallInteger('infants')->default(0);
            $table->unsignedSmallInteger('rooms')->default(1);
            $table->text('special_request')->nullable();
            $table->decimal('base_amount', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->string('currency', 5)->default('INR');
            $table->string('status', 20)->default('pending')->index();       // pending|confirmed|cancelled|completed
            $table->string('payment_status', 20)->default('unpaid')->index(); // unpaid|partial|paid|refunded
            $table->text('admin_note')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->string('gateway', 30)->default('razorpay');
            $table->string('order_id')->nullable()->index();
            $table->string('payment_id')->nullable()->index();
            $table->string('signature')->nullable();
            $table->decimal('amount', 12, 2);
            $table->string('currency', 5)->default('INR');
            $table->string('method', 50)->nullable();
            $table->string('status', 20)->default('created')->index(); // created|captured|failed|refunded
            $table->json('meta')->nullable();
            $table->timestamps();
        });

        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->morphs('wishable');
            $table->timestamps();
            $table->unique(['user_id', 'wishable_id', 'wishable_type'], 'wishlist_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlists');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('bookings');
    }
};
