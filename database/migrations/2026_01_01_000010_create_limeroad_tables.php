<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('segment')->default('women'); // women, men, kids, home
            $table->string('image');
            $table->string('badge')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_featured')->default(true);
            $table->timestamps();
        });

        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('segment')->default('all'); // all, women, men, kids, home
            $table->string('image');
            $table->string('cta_text')->default('SHOP NOW');
            $table->string('link_category')->nullable();
            $table->string('bg_gradient')->nullable();
            $table->string('offer_tag')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('brand');
            $table->string('segment')->default('women'); // women, men, kids, home
            $table->integer('price');
            $table->integer('mrp');
            $table->integer('discount_percent');
            $table->string('image');
            $table->json('gallery')->nullable();
            $table->json('sizes')->nullable();
            $table->json('colors')->nullable();
            $table->json('specs')->nullable();
            $table->text('description')->nullable();
            $table->decimal('rating', 3, 1)->default(4.3);
            $table->integer('reviews_count')->default(120);
            $table->integer('likes_count')->default(340);
            $table->integer('stock')->default(50);
            $table->string('badge')->nullable(); // BESTSELLER, TRENDING, BOGO, NEW
            $table->boolean('is_trending')->default(false);
            $table->boolean('cod_available')->default(true);
            $table->boolean('free_delivery')->default(true);
            $table->timestamps();
        });

        Schema::create('looks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('segment')->default('women');
            $table->string('curator_name');
            $table->string('curator_handle');
            $table->string('curator_avatar');
            $table->string('cover_image');
            $table->string('style_tag')->default('Festive Edit');
            $table->text('description')->nullable();
            $table->json('product_ids');
            $table->integer('likes_count')->default(520);
            $table->integer('shares_count')->default(85);
            $table->timestamps();
        });

        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('title');
            $table->string('description');
            $table->string('discount_type')->default('flat'); // flat, percent
            $table->integer('discount_value');
            $table->integer('min_order_amount')->default(499);
            $table->integer('max_discount')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->string('customer_email')->nullable();
            $table->string('pincode');
            $table->string('address');
            $table->string('city');
            $table->string('state');
            $table->string('payment_method')->default('COD'); // COD, UPI, CARD
            $table->string('payment_status')->default('Pending');
            $table->string('order_status')->default('Confirmed'); // Confirmed, Packed, Shipped, Out for Delivery, Delivered, Cancelled
            $table->integer('subtotal_mrp');
            $table->integer('product_discount');
            $table->integer('coupon_discount')->default(0);
            $table->string('coupon_code')->nullable();
            $table->integer('delivery_charge')->default(0);
            $table->integer('total_amount');
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->string('product_title');
            $table->string('product_brand');
            $table->string('product_image');
            $table->string('size')->default('M');
            $table->string('color')->nullable();
            $table->integer('price');
            $table->integer('mrp');
            $table->integer('quantity')->default(1);
            $table->timestamps();
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->string('reviewer_name');
            $table->integer('rating')->default(5);
            $table->text('comment');
            $table->boolean('verified_buyer')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('coupons');
        Schema::dropIfExists('looks');
        Schema::dropIfExists('products');
        Schema::dropIfExists('banners');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('site_settings');
    }
};
