<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations - Complete Database Schema
     */
    public function up(): void
    {
        // 1. Users Table
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->boolean('is_admin')->default(false);
            $table->text('two_factor_secret')->nullable();
            $table->boolean('two_factor_enabled')->default(false);
            $table->timestamp('two_factor_setup_at')->nullable();
            $table->timestamps();

            $table->index('email');
        });

        // 2. Settings Table
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();

            $table->index('key');
        });

        // 3. Categories Table
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();

            $table->index('slug');
            $table->index(['active', 'order']);
        });

        // 4. Products Table
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();

            // Category Relations
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('category')->nullable(); // Legacy field
            $table->string('sku')->nullable()->unique();

            // Content
            $table->text('description')->nullable();

            // Media
            $table->string('image')->nullable();
            $table->json('gallery')->nullable();

            // Pricing
            $table->decimal('price', 10, 2)->default(0);
            $table->decimal('sale_price', 10, 2)->nullable();

            // Inventory
            $table->boolean('in_stock')->default(true);
            $table->integer('stock')->default(0);

            // Product Details
            $table->decimal('weight', 8, 2)->nullable();
            $table->decimal('width', 8, 2)->nullable();
            $table->decimal('height', 8, 2)->nullable();
            $table->decimal('depth', 8, 2)->nullable();
            $table->string('color')->nullable();
            $table->string('material')->nullable();
            $table->string('brand')->nullable();
            $table->json('tags')->nullable();

            // Status & Type
            $table->string('status')->default('draft');
            $table->string('product_type')->nullable();

            $table->timestamps();

            // Indexes
            $table->index('slug');
            $table->index('status');
            $table->index('price');
            $table->index('in_stock');
            $table->index('category');
            $table->index(['status', 'category']); // Composite index
        });

        // 5. Reviews Table
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('name');
            $table->string('email')->nullable();
            $table->integer('rating')->default(5);
            $table->text('comment')->nullable();
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->timestamps();

            $table->index(['product_id', 'status']);
            $table->index('rating');
            $table->index('status');
        });

        // 6. Orders Table
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('product_id')->nullable();
            $table->string('product_slug')->nullable();
            $table->string('product_title')->nullable();

            // Customer Information
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('phone');
            $table->string('governorate')->nullable();
            $table->text('address');

            // Order Summary
            $table->integer('quantity')->default(1);
            $table->integer('total')->default(0);
            $table->text('message')->nullable();

            // Meta
            $table->string('source_ip')->nullable();
            $table->string('fingerprint')->nullable();
            $table->string('status')->default('new');
            $table->timestamps();

            $table->index('status');
            $table->index('email');
            $table->index('phone');
            $table->index('created_at');
            $table->index('fingerprint');
        });

        // 7. Order Items Table
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();

            // Product snapshot
            $table->string('product_slug');
            $table->string('title');

            // Pricing
            $table->integer('price');
            $table->integer('qty');

            $table->timestamps();

            $table->index('order_id');
            $table->index('product_slug');
        });

        // 8. Archived Orders Table
        Schema::create('archived_orders', function (Blueprint $table) {
            $table->id();

            // Link back to original order
            $table->unsignedBigInteger('original_order_id')->nullable();

            // Primary product snapshot
            $table->unsignedBigInteger('product_id')->nullable();
            $table->string('product_slug')->nullable();
            $table->string('product_title')->nullable();

            // Customer Information
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('phone');
            $table->string('governorate')->nullable();
            $table->text('address');

            // Order Summary
            $table->integer('quantity')->default(1);
            $table->integer('total')->default(0);
            $table->text('message')->nullable();

            // Meta
            $table->string('source_ip')->nullable();
            $table->string('fingerprint')->nullable();
            $table->string('status');

            // Archive Information
            $table->timestamp('order_created_at')->nullable();
            $table->timestamp('archived_at')->nullable();

            $table->timestamps();

            $table->index('original_order_id');
            $table->index('status');
            $table->index('archived_at');
        });

        // 9. Contacts Table
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('phone');
            $table->text('message');
            $table->string('status')->default('new');

            $table->timestamps();

            $table->index('status');
            $table->index('email');
            $table->index('created_at');
        });

        // 10. Unified SEO Settings Table
        Schema::create('unified_seo_settings', function (Blueprint $table) {
            $table->id();

            // Home Page SEO
            $table->string('home_title')->nullable();
            $table->string('home_meta_title')->nullable();
            $table->text('home_meta_description')->nullable();
            $table->text('home_meta_keywords')->nullable();
            $table->string('home_og_title')->nullable();
            $table->text('home_og_description')->nullable();
            $table->string('home_canonical')->nullable();
            $table->integer('home_priority')->default(10);
            $table->string('home_frequency')->default('weekly');
            $table->boolean('home_active')->default(true);
            $table->boolean('home_indexable')->default(true);

            // About Page SEO
            $table->string('about_title')->nullable();
            $table->string('about_meta_title')->nullable();
            $table->text('about_meta_description')->nullable();
            $table->text('about_meta_keywords')->nullable();
            $table->string('about_og_title')->nullable();
            $table->text('about_og_description')->nullable();
            $table->string('about_canonical')->nullable();
            $table->integer('about_priority')->default(8);
            $table->string('about_frequency')->default('monthly');
            $table->boolean('about_active')->default(true);
            $table->boolean('about_indexable')->default(true);

            // Contact Page SEO
            $table->string('contact_title')->nullable();
            $table->string('contact_meta_title')->nullable();
            $table->text('contact_meta_description')->nullable();
            $table->text('contact_meta_keywords')->nullable();
            $table->string('contact_og_title')->nullable();
            $table->text('contact_og_description')->nullable();
            $table->string('contact_canonical')->nullable();
            $table->integer('contact_priority')->default(7);
            $table->string('contact_frequency')->default('monthly');
            $table->boolean('contact_active')->default(true);
            $table->boolean('contact_indexable')->default(true);

            // Products Page SEO
            $table->string('products_title')->nullable();
            $table->string('products_meta_title')->nullable();
            $table->text('products_meta_description')->nullable();
            $table->text('products_meta_keywords')->nullable();
            $table->string('products_og_title')->nullable();
            $table->text('products_og_description')->nullable();
            $table->string('products_canonical')->nullable();
            $table->integer('products_priority')->default(9);
            $table->string('products_frequency')->default('weekly');
            $table->boolean('products_active')->default(true);
            $table->boolean('products_indexable')->default(true);

            // Global SEO
            $table->string('site_name')->nullable();
            $table->string('default_og_image')->nullable();

            $table->timestamps();
        });

        // 11. Activity Logs Table
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action');
            $table->string('model_type')->nullable();
            $table->unsignedBigInteger('model_id')->nullable();
            $table->text('description')->nullable();
            $table->json('properties')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index(['model_type', 'model_id']);
        });

        // 12. Security Events Table
        Schema::create('security_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('event_type');
            $table->string('status')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->json('device_info')->nullable();
            $table->string('location')->nullable();
            $table->text('description')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('occurred_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index('event_type');
            $table->index('status');
        });

        // 13. Device Sessions Table
        Schema::create('device_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('device_id');
            $table->string('device_name')->nullable();
            $table->string('device_type')->nullable();
            $table->string('browser')->nullable();
            $table->string('operating_system')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('location')->nullable();
            $table->boolean('is_blocked')->default(false);
            $table->timestamp('last_activity')->nullable();
            $table->timestamp('first_seen')->nullable();
            $table->text('user_agent')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'device_id']);
            $table->index('is_blocked');
            $table->index('last_activity');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('device_sessions');
        Schema::dropIfExists('security_events');
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('unified_seo_settings');
        Schema::dropIfExists('contacts');
        Schema::dropIfExists('archived_orders');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('users');
    }
};
