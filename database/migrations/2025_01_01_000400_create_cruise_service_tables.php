<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['cruises', 'services'] as $tbl) {
            Schema::create($tbl, function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('badge', 100)->nullable();
                $table->string('title')->nullable();
                $table->string('location')->nullable();
                $table->string('thumbnail')->nullable();
                $table->string('banner')->nullable();
                $table->longText('intro')->nullable();
                $table->string('cta_title')->nullable();
                $table->longText('cta_text')->nullable();
                $table->decimal('starting_price', 12, 2)->nullable();
                $table->decimal('offer_price', 12, 2)->nullable();
                $table->decimal('rating', 3, 2)->default(5);
                $table->boolean('featured')->default(false);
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
        }

        Schema::create('content_blocks', function (Blueprint $table) {
            $table->id();
            $table->morphs('blockable');                  // Cruise | Service
            $table->string('title');
            $table->longText('body')->nullable();
            $table->json('items')->nullable();            // bullet list (html allowed)
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('image')->nullable();
            $table->text('excerpt')->nullable();
            $table->longText('content')->nullable();
            $table->string('author')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->boolean('status')->default(true)->index();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->string('canonical_url')->nullable();
            $table->string('og_image')->nullable();
            $table->timestamps();
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('banner')->nullable();
            $table->longText('content')->nullable();
            $table->boolean('status')->default(true)->index();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->string('canonical_url')->nullable();
            $table->string('og_image')->nullable();
            $table->timestamps();
        });

        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('subject')->nullable();
            $table->text('message')->nullable();
            $table->string('source', 50)->default('contact');
            $table->string('page_url')->nullable();
            $table->string('status', 20)->default('new')->index();
            $table->timestamps();
        });

        Schema::create('newsletters', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['newsletters', 'enquiries', 'pages', 'blogs', 'content_blocks', 'services', 'cruises'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
