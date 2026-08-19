<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->foreignId('destination_id')->nullable()->constrained('destinations')->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('package_code', 50)->nullable()->unique();
            $table->string('thumbnail')->nullable();
            $table->string('banner')->nullable();
            $table->string('badge', 50)->nullable();          // Featured / Bestseller / New
            $table->string('badge_color', 20)->nullable();
            $table->string('location')->nullable();
            $table->string('duration', 100)->nullable();      // "7 Days"
            $table->unsignedSmallInteger('days')->default(0);
            $table->unsignedSmallInteger('nights')->default(0);
            $table->string('group_size', 100)->nullable();
            $table->string('package_type', 100)->nullable();
            $table->string('date_text', 100)->nullable();     // "Flexible Dates"
            $table->decimal('starting_price', 12, 2)->default(0);
            $table->decimal('offer_price', 12, 2)->nullable();
            $table->decimal('discount', 5, 2)->default(0);
            $table->decimal('rating', 3, 2)->default(5);
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->longText('terms_conditions')->nullable();
            $table->longText('important_notes')->nullable();
            $table->longText('cancellation_policy')->nullable();
            $table->longText('payment_policy')->nullable();
            $table->boolean('featured')->default(false)->index();
            $table->boolean('popular')->default(false)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('status')->default(true)->index();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->string('canonical_url')->nullable();
            $table->string('og_image')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('package_galleries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->string('image');
            $table->string('alt')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('package_departures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->date('departure_date');
            $table->decimal('price', 12, 2)->nullable();
            $table->unsignedInteger('seats')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        Schema::create('package_hotels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->string('hotel_name');
            $table->string('hotel_category', 50)->nullable();  // 3 Star / 4 Star
            $table->string('room_type', 100)->nullable();
            $table->unsignedSmallInteger('nights')->default(1);
            $table->string('meal_plan', 100)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('package_itineraries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('day_number');
            $table->string('title');
            $table->string('time_slot', 100)->nullable();
            $table->longText('description')->nullable();
            $table->timestamps();
        });

        // inclusions | exclusions | highlights (grouped bullet lists)
        Schema::create('package_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20)->index();          // inclusion|exclusion|highlight
            $table->string('group_title')->nullable();    // for highlight groups
            $table->text('content');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('package_faqs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->string('question');
            $table->longText('answer');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['package_faqs', 'package_items', 'package_itineraries', 'package_hotels', 'package_departures', 'package_galleries', 'packages'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
