<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Look;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_name' => 'MDX Fashion',
            'site_sub_badge' => 'এক্সক্লুসিভ স্টোর',
            'site_tagline' => 'আপনার পছন্দের বিশ্বস্ত অনলাইন ফ্যাশন শপ',
            'primary_color' => '#111827',
            'accent_color' => '#D4AF37',
            'bg_color' => '#F9FAFB',
            'promo_bar_enabled' => '1',
            'promo_bar_text' => '১৫% অতিরিক্ত ছাড় - কুপন কোড: MDX15 | ক্যাশ অন ডেলিভারি সহজলভ্য',
            'promo_bar_code' => 'MDX15',
            'free_shipping_threshold' => '299',
            'delivery_charge' => '0',
            'support_phone' => '+91 98833 98842',
            'support_email' => 'ska903138@gmail.com',
            'whatsapp_number' => '919883398842',
            'footer_about' => 'MDX Fashion হল আপনার নিজস্ব বিশ্বস্ত ফ্যাশন শপ। শাড়ি, কুর্তি, ড্রেস, পাঞ্জাবি, ছেলেদের ও বাচ্চাদের সেরা কালেকশন এখন হাতের মুঠোয় সহজ ক্যাশ অন ডেলিভারিতে।',
            'copyright_text' => '© ২০২৬ MDX Fashion. সর্বস্বত্ব সংরক্ষিত।',
            'apk_download_url' => '/download/MDX_Fashion.apk',
        ];

        foreach ($settings as $key => $val) {
            SiteSetting::setKey($key, $val);
            // Call Video Products & Categories Seeder matching exact APK Video
        $this->call(VideoProductsSeeder::class);
    }

        // 1. Seed the Exact 14 Circular Bubble Categories from Screenshot 1 & 7 + Men/Kids/Home
        $categoriesData = [
            ['name' => 'শীতকালীন', 'slug' => 'women-winter', 'segment' => 'women', 'badge' => null, 'sort_order' => 1, 'image' => 'https://images.unsplash.com/photo-1539533018447-63fcce2678e3?auto=format&fit=crop&w=240&q=80'],
            ['name' => 'সোয়েটশার্ট', 'slug' => 'women-sweatshirts', 'segment' => 'women', 'badge' => null, 'sort_order' => 2, 'image' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=240&q=80'],
            ['name' => 'শাড়ি', 'slug' => 'women-sarees', 'segment' => 'women', 'badge' => null, 'sort_order' => 3, 'image' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=240&q=80'],
            ['name' => 'এথনিক সেট', 'slug' => 'women-ethnic-sets', 'segment' => 'women', 'badge' => null, 'sort_order' => 4, 'image' => 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=240&q=80'],
            ['name' => 'ড্রেস', 'slug' => 'women-dresses', 'segment' => 'women', 'badge' => null, 'sort_order' => 5, 'image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=240&q=80'],
            ['name' => 'কুর্তি', 'slug' => 'women-kurtas', 'segment' => 'women', 'badge' => null, 'sort_order' => 6, 'image' => 'https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?auto=format&fit=crop&w=240&q=80'],
            ['name' => 'জ্যাকেট', 'slug' => 'women-jackets', 'segment' => 'women', 'badge' => null, 'sort_order' => 7, 'image' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=240&q=80'],
            ['name' => 'টপস', 'slug' => 'women-tops', 'segment' => 'women', 'badge' => null, 'sort_order' => 8, 'image' => 'https://images.unsplash.com/photo-1564257631407-4deb1f99d992?auto=format&fit=crop&w=240&q=80'],
            ['name' => 'কো-অর্ড সেট', 'slug' => 'women-coord-sets', 'segment' => 'women', 'badge' => null, 'sort_order' => 9, 'image' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=240&q=80'],
            ['name' => 'বটমওয়্যার', 'slug' => 'women-bottoms', 'segment' => 'women', 'badge' => null, 'sort_order' => 10, 'image' => 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?auto=format&fit=crop&w=240&q=80'],
            ['name' => 'স্যুট', 'slug' => 'women-suits', 'segment' => 'women', 'badge' => null, 'sort_order' => 11, 'image' => 'https://images.unsplash.com/photo-1585487000160-6ebcfceb0d03?auto=format&fit=crop&w=240&q=80'],
            ['name' => 'নাইটওয়্যার', 'slug' => 'women-lingerie', 'segment' => 'women', 'badge' => null, 'sort_order' => 12, 'image' => 'https://images.unsplash.com/photo-1516762689617-e1cffcef479d?auto=format&fit=crop&w=240&q=80'],
            ['name' => 'জুতো', 'slug' => 'women-footwear', 'segment' => 'women', 'badge' => null, 'sort_order' => 13, 'image' => 'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?auto=format&fit=crop&w=240&q=80'],
            ['name' => 'অন্যান্য', 'slug' => 'women-accessories', 'segment' => 'women', 'badge' => null, 'sort_order' => 14, 'image' => 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=240&q=80'],

            // MEN
            ['name' => 'টি-শার্ট', 'slug' => 'men-tshirts', 'segment' => 'men', 'badge' => null, 'sort_order' => 15, 'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=240&q=80'],
            ['name' => 'শার্ট', 'slug' => 'men-shirts', 'segment' => 'men', 'badge' => null, 'sort_order' => 16, 'image' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=240&q=80'],
            ['name' => 'জিন্স', 'slug' => 'men-jeans', 'segment' => 'men', 'badge' => null, 'sort_order' => 17, 'image' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?auto=format&fit=crop&w=240&q=80'],
            ['name' => 'কুর্তি ও পাঞ্জাবি', 'slug' => 'men-kurtas', 'segment' => 'men', 'badge' => null, 'sort_order' => 18, 'image' => 'https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=240&q=80'],
            ['name' => 'ট্রাউজার', 'slug' => 'men-trousers', 'segment' => 'men', 'badge' => null, 'sort_order' => 19, 'image' => 'https://images.unsplash.com/photo-1473966968600-fa801b869a1a?auto=format&fit=crop&w=240&q=80'],
            ['name' => 'পুরুষদের জুতো', 'slug' => 'men-footwear', 'segment' => 'men', 'badge' => null, 'sort_order' => 20, 'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=240&q=80'],
            ['name' => 'উইন্টার ওয়্যার', 'slug' => 'men-winter', 'segment' => 'men', 'badge' => null, 'sort_order' => 21, 'image' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=240&q=80'],
            ['name' => 'ঘড়ি ও অ্যাক্সেসরিজ', 'slug' => 'men-watches', 'segment' => 'men', 'badge' => null, 'sort_order' => 22, 'image' => 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?auto=format&fit=crop&w=240&q=80'],

            // KIDS
            ['name' => 'মেয়েদের ড্রেস', 'slug' => 'kids-girls-dresses', 'segment' => 'kids', 'badge' => null, 'sort_order' => 23, 'image' => 'https://images.unsplash.com/photo-1518831959646-742c3a14ebf7?auto=format&fit=crop&w=240&q=80'],
            ['name' => 'ছেলেদের পোশাক সেট', 'slug' => 'kids-boys-sets', 'segment' => 'kids', 'badge' => null, 'sort_order' => 24, 'image' => 'https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?auto=format&fit=crop&w=240&q=80'],
            ['name' => 'বাচ্চাদের এথনিক', 'slug' => 'kids-ethnic', 'segment' => 'kids', 'badge' => null, 'sort_order' => 25, 'image' => 'https://images.unsplash.com/photo-1503919545889-aef636e10ad4?auto=format&fit=crop&w=240&q=80'],
            ['name' => 'বাচ্চাদের জুতো', 'slug' => 'kids-footwear', 'segment' => 'kids', 'badge' => null, 'sort_order' => 26, 'image' => 'https://images.unsplash.com/photo-1514989940723-e8e51635b782?auto=format&fit=crop&w=240&q=80'],

            // HOME
            ['name' => 'বেডশিট', 'slug' => 'home-bedsheets', 'segment' => 'home', 'badge' => null, 'sort_order' => 27, 'image' => 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=240&q=80'],
            ['name' => 'কুশন কভার', 'slug' => 'home-cushions', 'segment' => 'home', 'badge' => null, 'sort_order' => 28, 'image' => 'https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?auto=format&fit=crop&w=240&q=80'],
            ['name' => 'ঘর সাজানোর সামগ্রী', 'slug' => 'home-decor', 'segment' => 'home', 'badge' => null, 'sort_order' => 29, 'image' => 'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?auto=format&fit=crop&w=240&q=80'],
            ['name' => 'রান্নাঘর সামগ্রী', 'slug' => 'home-kitchen', 'segment' => 'home', 'badge' => null, 'sort_order' => 30, 'image' => 'https://images.unsplash.com/photo-1556911220-bff31c812dba?auto=format&fit=crop&w=240&q=80'],
        ];

        $catMap = [];
        foreach ($categoriesData as $cat) {
            $created = Category::create($cat);
            $catMap[$cat['slug']] = $created->id;
            // Call Video Products & Categories Seeder matching exact APK Video
        $this->call(VideoProductsSeeder::class);
    }

        // 2. Seed Exact Banners from Screenshot 1 & 7
        $banners = [
            [
                'title' => 'Bottomwear For Every Mood',
                'subtitle' => 'Jeans | Trousers | Skirts | Shorts & more',
                'segment' => 'women',
                'image' => 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?auto=format&fit=crop&w=800&q=80',
                'cta_text' => '15% OFF on prepaid orders',
                'link_category' => 'women-bottoms',
                'bg_gradient' => 'linear-gradient(135deg, #5D4E46 0%, #8D796E 100%)',
                'offer_tag' => '15% OFF',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'MOVE MORE Sweat Better',
                'subtitle' => 'Sportswear for Your Everyday Hustle',
                'segment' => 'women',
                'image' => 'https://images.unsplash.com/photo-1517838277536-f5f99be501cd?auto=format&fit=crop&w=800&q=80',
                'cta_text' => 'Starting From ₹249',
                'link_category' => 'women-tops',
                'bg_gradient' => 'linear-gradient(135deg, #ECEFF1 0%, #CFD8DC 100%)',
                'offer_tag' => 'Starting From ₹249',
                'sort_order' => 2,
                'is_active' => true,
            ],
        ];

        foreach ($banners as $b) {
            Banner::create($b);
            // Call Video Products & Categories Seeder matching exact APK Video
        $this->call(VideoProductsSeeder::class);
    }

        // 3. Seed Products with distinct 4-image galleries so EVERY product/story card renders the exact 4-photo collage from the screenshot
        $productsData = [
            [
                'category_id' => $catMap['women-tops'],
                'title' => 'Blue & Ivory Crochet Lace Panel Sleeveless Boho Top',
                'slug' => 'blue-ivory-crochet-lace-sleeveless-top',
                'brand' => 'Oxolloxo',
                'segment' => 'women',
                'price' => 499,
                'mrp' => 1599,
                'discount_percent' => 69,
                'image' => 'https://images.unsplash.com/photo-1564257631407-4deb1f99d992?auto=format&fit=crop&w=600&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1564257631407-4deb1f99d992?auto=format&fit=crop&w=600&q=80',
                    'https://images.unsplash.com/photo-1551163943-3f6a855d1153?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1485968579580-b6d095142e6e?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=400&q=80',
                ],
                'sizes' => ['XS', 'S', 'M', 'L', 'XL'],
                'colors' => ['Blue & Ivory', 'White'],
                'specs' => ['Fabric' => '100% Cotton Crochet Lace', 'Fit' => 'Regular Fit', 'Curator' => 'Ankita Manot'],
                'description' => 'Handcrafted bohemian blue and white crochet lace sleeveless top from LimeRoad Exclusive Story.',
                'rating' => 4.5,
                'reviews_count' => 420,
                'likes_count' => 1480,
                'stock' => 75,
                'badge' => '+27',
                'is_trending' => true,
            ],
            [
                'category_id' => $catMap['women-tops'],
                'title' => 'Sunshine Yellow Tie-Dye Shibori Relaxed Casual Shirt',
                'slug' => 'sunshine-yellow-tie-dye-relaxed-shirt',
                'brand' => 'Miss Chase',
                'segment' => 'women',
                'price' => 549,
                'mrp' => 1799,
                'discount_percent' => 69,
                'image' => 'https://images.unsplash.com/photo-1551163943-3f6a855d1153?auto=format&fit=crop&w=600&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1551163943-3f6a855d1153?auto=format&fit=crop&w=600&q=80',
                    'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=400&q=80',
                ],
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'colors' => ['Sunshine Yellow', 'Lilac Pink', 'Sky Blue'],
                'specs' => ['Fabric' => 'Liva Viscose Rayon', 'Pattern' => 'Tie & Dye'],
                'description' => 'Vibrant sunshine yellow tie-dye button-down shirt styled by Ankita Manot.',
                'rating' => 4.6,
                'reviews_count' => 530,
                'likes_count' => 1920,
                'stock' => 60,
                'badge' => '+27',
                'is_trending' => true,
            ],
            [
                'category_id' => $catMap['women-bottoms'],
                'title' => 'High-Waist Ice Blue Wide-Leg Flared Palazzo Denim Jeans',
                'slug' => 'high-waist-ice-blue-wide-leg-palazzo-jeans',
                'brand' => 'Cottinfab',
                'segment' => 'women',
                'price' => 699,
                'mrp' => 2299,
                'discount_percent' => 70,
                'image' => 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?auto=format&fit=crop&w=600&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?auto=format&fit=crop&w=600&q=80',
                    'https://images.unsplash.com/photo-1584370848010-d7fe6bc767ec?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1542272604-787c3835535d?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1475178626620-a4d074967452?auto=format&fit=crop&w=400&q=80',
                ],
                'sizes' => ['26', '28', '30', '32', '34'],
                'colors' => ['Ice Blue', 'Mid Indigo', 'Classic Blue'],
                'specs' => ['Fabric' => 'Comfort Stretch Cotton Denim', 'Fit' => 'Wide Leg Flared'],
                'description' => 'Bestselling high-rise wide leg denim jeans for an elongated, effortlessly chic silhouette.',
                'rating' => 4.7,
                'reviews_count' => 890,
                'likes_count' => 2740,
                'stock' => 95,
                'badge' => '+27',
                'is_trending' => true,
            ],
            [
                'category_id' => $catMap['women-coord-sets'],
                'title' => 'Espresso Brown V-Neck Dolman Sleeve Lounge & Travel Co-Ord Set',
                'slug' => 'espresso-brown-vneck-dolman-coord-set',
                'brand' => 'Globus',
                'segment' => 'women',
                'price' => 749,
                'mrp' => 2499,
                'discount_percent' => 70,
                'image' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=600&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=600&q=80',
                    'https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1469334031218-e382a71b716b?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1485230895905-ec40ba36b9bc?auto=format&fit=crop&w=400&q=80',
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'colors' => ['Espresso Brown', 'Sage Green', 'Ivory'],
                'specs' => ['Fabric' => 'Breathable Linen Blend', 'Set' => 'Top & Tapered Pant'],
                'description' => 'Minimalist monochrome co-ord set designed for all-day comfort and resort elegance.',
                'rating' => 4.5,
                'reviews_count' => 340,
                'likes_count' => 1350,
                'stock' => 50,
                'badge' => '+24',
                'is_trending' => true,
            ],
            [
                'category_id' => $catMap['women-dresses'],
                'title' => 'Lavender Embroidered Yoke Boho Resort Tunic Midi Dress',
                'slug' => 'lavender-embroidered-yoke-boho-tunic-dress',
                'brand' => 'Mojilaa',
                'segment' => 'women',
                'price' => 599,
                'mrp' => 1999,
                'discount_percent' => 70,
                'image' => 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=600&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=600&q=80',
                    'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?auto=format&fit=crop&w=400&q=80',
                ],
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'colors' => ['Lavender', 'Resort White'],
                'specs' => ['Fabric' => 'Soft Viscose Cambric', 'Embroidery' => 'Multi-Thread Yoke'],
                'description' => 'Breezy lavender embroidered tunic dress curated by Ankita Manot.',
                'rating' => 4.6,
                'reviews_count' => 510,
                'likes_count' => 1760,
                'stock' => 65,
                'badge' => '+28',
                'is_trending' => true,
            ],
            [
                'category_id' => $catMap['women-tops'],
                'title' => 'Rust Brown Botanical Floral Printed V-Neck Peplum Blouse',
                'slug' => 'rust-brown-botanical-floral-peplum-blouse',
                'brand' => 'Drape And Dazzle',
                'segment' => 'women',
                'price' => 469,
                'mrp' => 1549,
                'discount_percent' => 70,
                'image' => 'https://images.unsplash.com/photo-1485968579580-b6d095142e6e?auto=format&fit=crop&w=600&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1485968579580-b6d095142e6e?auto=format&fit=crop&w=600&q=80',
                    'https://images.unsplash.com/photo-1564257631407-4deb1f99d992?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1551163943-3f6a855d1153?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=400&q=80',
                ],
                'sizes' => ['XS', 'S', 'M', 'L', 'XL'],
                'colors' => ['Rust Floral', 'Mustard Floral'],
                'specs' => ['Fabric' => 'Crinkled Crepe', 'Sleeve' => '3/4th Sleeves'],
                'description' => 'Earthy botanical floral top designed for effortless casual and work styling.',
                'rating' => 4.4,
                'reviews_count' => 380,
                'likes_count' => 1290,
                'stock' => 80,
                'badge' => '+22',
                'is_trending' => true,
            ],
            [
                'category_id' => $catMap['women-tops'],
                'title' => 'Powder Blue Off-Shoulder Eyelet Lace Ruffle Summer Top',
                'slug' => 'powder-blue-off-shoulder-eyelet-ruffle-top',
                'brand' => 'Hive91',
                'segment' => 'women',
                'price' => 529,
                'mrp' => 1699,
                'discount_percent' => 69,
                'image' => 'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?auto=format&fit=crop&w=600&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?auto=format&fit=crop&w=600&q=80',
                    'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1564257631407-4deb1f99d992?auto=format&fit=crop&w=400&q=80',
                ],
                'sizes' => ['XS', 'S', 'M', 'L'],
                'colors' => ['Powder Blue', 'Coral Red'],
                'specs' => ['Fabric' => 'Schiffli Cotton Poplin', 'Neck' => 'Off-Shoulder Bardot'],
                'description' => 'Chic powder-blue off-shoulder schiffli top curated by Ankita Manot.',
                'rating' => 4.5,
                'reviews_count' => 295,
                'likes_count' => 1420,
                'stock' => 55,
                'badge' => '+19',
                'is_trending' => true,
            ],
            [
                'category_id' => $catMap['women-bottoms'],
                'title' => 'Maroon Drawstring Waist Linen Wide-Leg Relaxed Palazzo Pants',
                'slug' => 'maroon-drawstring-waist-linen-palazzo-pants',
                'brand' => 'Anubhutte',
                'segment' => 'women',
                'price' => 499,
                'mrp' => 1599,
                'discount_percent' => 69,
                'image' => 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=600&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=600&q=80',
                    'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=400&q=80',
                ],
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'colors' => ['Wine Maroon', 'Lilac Pink', 'Jet Black'],
                'specs' => ['Fabric' => 'Cotton Linen Blend', 'Waist' => 'Elasticated Drawstring'],
                'description' => 'All-day comfort drawstring wide-leg trousers in rich solid hues.',
                'rating' => 4.6,
                'reviews_count' => 620,
                'likes_count' => 1890,
                'stock' => 90,
                'badge' => '+25',
                'is_trending' => true,
            ],
            [
                'category_id' => $catMap['women-lingerie'],
                'title' => 'Blush Pink Floral Printed Pure Cotton Collar Nightwear Pyjama Set',
                'slug' => 'blush-pink-floral-cotton-nightwear-pyjama-set',
                'brand' => 'Clovia',
                'segment' => 'women',
                'price' => 449,
                'mrp' => 1499,
                'discount_percent' => 70,
                'image' => 'https://images.unsplash.com/photo-1516762689617-e1cffcef479d?auto=format&fit=crop&w=600&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1516762689617-e1cffcef479d?auto=format&fit=crop&w=600&q=80',
                    'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1564257631407-4deb1f99d992?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1551163943-3f6a855d1153?auto=format&fit=crop&w=400&q=80',
                ],
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'colors' => ['Blush Pink', 'Powder Blue'],
                'specs' => ['Fabric' => '100% Super Combed Cotton'],
                'description' => 'Feather-soft breathable cotton lounge and sleepwear pyjama set.',
                'rating' => 4.6,
                'reviews_count' => 610,
                'likes_count' => 1840,
                'stock' => 110,
                'badge' => '+29',
                'is_trending' => true,
            ],
            [
                'category_id' => $catMap['women-coord-sets'],
                'title' => 'Periwinkle Blue Tailored Waistcoat Vest & Wide-Leg Trouser Set',
                'slug' => 'periwinkle-blue-tailored-waistcoat-trouser-set',
                'brand' => 'Aurelia',
                'segment' => 'women',
                'price' => 899,
                'mrp' => 2999,
                'discount_percent' => 70,
                'image' => 'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=600&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=600&q=80',
                    'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?auto=format&fit=crop&w=400&q=80',
                ],
                'sizes' => ['XS', 'S', 'M', 'L', 'XL'],
                'colors' => ['Periwinkle Blue', 'Olive Green', 'Crimson'],
                'specs' => ['Fabric' => 'Tailored Suiting Crepe'],
                'description' => 'Power-dressing waistcoat vest paired with flowy high-waisted pleated palazzos.',
                'rating' => 4.7,
                'reviews_count' => 475,
                'likes_count' => 2210,
                'stock' => 44,
                'badge' => '+20',
                'is_trending' => true,
            ],
            [
                'category_id' => $catMap['women-tops'],
                'title' => 'Mustard & White Bandhani Print Bishop-Sleeve Satin Shirt',
                'slug' => 'mustard-white-bandhani-bishop-sleeve-shirt',
                'brand' => 'Moomaya',
                'segment' => 'women',
                'price' => 479,
                'mrp' => 1599,
                'discount_percent' => 70,
                'image' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=600&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=600&q=80',
                    'https://images.unsplash.com/photo-1551163943-3f6a855d1153?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1564257631407-4deb1f99d992?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?auto=format&fit=crop&w=400&q=80',
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'colors' => ['Mustard Gold', 'Maroon'],
                'specs' => ['Fabric' => 'Silky Crepe Satin'],
                'description' => 'Fusion print satin shirt that transitions effortlessly from office hours to dinner.',
                'rating' => 4.4,
                'reviews_count' => 315,
                'likes_count' => 1190,
                'stock' => 68,
                'badge' => '+12',
                'is_trending' => true,
            ],
            [
                'category_id' => $catMap['women-dresses'],
                'title' => 'Cobalt Blue & White Porcelain Floral Halter Front-Slit Midi Dress',
                'slug' => 'cobalt-blue-white-floral-halter-midi-dress',
                'brand' => 'Styli',
                'segment' => 'women',
                'price' => 649,
                'mrp' => 2199,
                'discount_percent' => 70,
                'image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=600&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=600&q=80',
                    'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?auto=format&fit=crop&w=400&q=80',
                ],
                'sizes' => ['XS', 'S', 'M', 'L', 'XL'],
                'colors' => ['Cobalt Blue Floral'],
                'specs' => ['Fabric' => 'Viscose Georgette'],
                'description' => 'Resort-ready porcelain floral print halter dress with a flattering front slit.',
                'rating' => 4.6,
                'reviews_count' => 780,
                'likes_count' => 2650,
                'stock' => 54,
                'badge' => '+21',
                'is_trending' => true,
            ],

            // MEN, KIDS & HOME PRODUCTS
            [
                'category_id' => $catMap['men-shirts'],
                'title' => 'Olive Green Pure Linen Mandarin Collar Roll-Up Sleeve Casual Shirt',
                'slug' => 'olive-green-pure-linen-mandarin-casual-shirt',
                'brand' => 'Ketch',
                'segment' => 'men',
                'price' => 549,
                'mrp' => 1849,
                'discount_percent' => 70,
                'image' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=600&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=600&q=80',
                    'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1542272604-787c3835535d?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=400&q=80',
                ],
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'colors' => ['Olive Green', 'Navy Blue'],
                'specs' => ['Fabric' => 'Cotton Linen Blend'],
                'description' => 'Bestselling men\'s mandarin collar casual shirt.',
                'rating' => 4.5,
                'reviews_count' => 1450,
                'likes_count' => 3120,
                'stock' => 95,
                'badge' => '+24',
                'is_trending' => true,
            ],
            [
                'category_id' => $catMap['men-tshirts'],
                'title' => 'Classic Navy & White Colorblock Pique Cotton Polo T-Shirt',
                'slug' => 'classic-navy-white-colorblock-polo-tshirt',
                'brand' => 'Classic Polo',
                'segment' => 'men',
                'price' => 449,
                'mrp' => 1499,
                'discount_percent' => 70,
                'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=600&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=600&q=80',
                    'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1524592094714-0f0654e20314?auto=format&fit=crop&w=400&q=80',
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'colors' => ['Navy Multi'],
                'specs' => ['Fabric' => '220 GSM Pique Cotton'],
                'description' => 'Signature bio-washed pique cotton polo t-shirt.',
                'rating' => 4.6,
                'reviews_count' => 920,
                'likes_count' => 2050,
                'stock' => 80,
                'badge' => '+18',
                'is_trending' => true,
            ],
            [
                'category_id' => $catMap['kids-girls-dresses'],
                'title' => 'Peach Satin & Tulle Net Butterfly Sequined Party Frock Dress',
                'slug' => 'peach-satin-tulle-butterfly-party-frock',
                'brand' => 'Hopscotch',
                'segment' => 'kids',
                'price' => 499,
                'mrp' => 1699,
                'discount_percent' => 71,
                'image' => 'https://images.unsplash.com/photo-1518831959646-742c3a14ebf7?auto=format&fit=crop&w=600&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1518831959646-742c3a14ebf7?auto=format&fit=crop&w=600&q=80',
                    'https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1503919545889-aef636e10ad4?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1514989940723-e8e51635b782?auto=format&fit=crop&w=400&q=80',
                ],
                'sizes' => ['2-3 Yrs', '4-5 Yrs', '6-7 Yrs'],
                'colors' => ['Peach Pink'],
                'specs' => ['Fabric' => 'Soft Tulle Net with Cotton Lining'],
                'description' => 'Magical princess party frock with soft cotton inner lining.',
                'rating' => 4.7,
                'reviews_count' => 390,
                'likes_count' => 1420,
                'stock' => 48,
                'badge' => '+15',
                'is_trending' => true,
            ],
            [
                'category_id' => $catMap['home-bedsheets'],
                'title' => '300 TC Jaipuri Floral King Size Glace Cotton Bedsheet Set',
                'slug' => '300-tc-jaipuri-floral-king-bedsheet-set',
                'brand' => 'Cortina',
                'segment' => 'home',
                'price' => 399,
                'mrp' => 1599,
                'discount_percent' => 75,
                'image' => 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=600&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=600&q=80',
                    'https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?auto=format&fit=crop&w=400&q=80',
                    'https://images.unsplash.com/photo-1556911220-bff31c812dba?auto=format&fit=crop&w=400&q=80',
                ],
                'sizes' => ['King Size (90 x 100 Inches)'],
                'colors' => ['Pastel Floral'],
                'specs' => ['Thread Count' => '300 TC Super Soft'],
                'description' => 'Ultra-soft wrinkle-free double bedsheet set.',
                'rating' => 4.6,
                'reviews_count' => 1640,
                'likes_count' => 4120,
                'stock' => 120,
                'badge' => '+22',
                'is_trending' => true,
            ],
        ];

        $createdProducts = [];
        foreach ($productsData as $p) {
            $prod = Product::create($p);
            $createdProducts[$p['slug']] = $prod->id;

            Review::create([
                'product_id' => $prod->id,
                'reviewer_name' => 'Priya Sharma',
                'rating' => 5,
                'comment' => 'Exact same quality and color as shown on LimeRoad!',
                'verified_buyer' => true,
            ]);
            // Call Video Products & Categories Seeder matching exact APK Video
        $this->call(VideoProductsSeeder::class);
    }

        // 4. Seed 12 "By Ankita Manot / LIMEROAD EXCLUSIVE STOR" 4-Photo Collage Cards matching all rows of the screenshots!
        $ankitaAvatar = 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&q=80';
        $looksData = [
            // Row 1 Card 1 (+27)
            [
                'title' => 'LIMEROAD EXCLUSIVE STOR',
                'slug' => 'ankita-manot-story-1',
                'segment' => 'women',
                'curator_name' => 'Ankita Manot',
                'curator_handle' => '+27',
                'curator_avatar' => $ankitaAvatar,
                'cover_image' => 'https://images.unsplash.com/photo-1564257631407-4deb1f99d992?auto=format&fit=crop&w=600&q=80',
                'style_tag' => '+27',
                'description' => 'Crochet lace sleeveless tops & summer separates.',
                'product_ids' => [
                    $createdProducts['blue-ivory-crochet-lace-sleeveless-top'],
                    $createdProducts['sunshine-yellow-tie-dye-relaxed-shirt'],
                    $createdProducts['powder-blue-off-shoulder-eyelet-ruffle-top'],
                    $createdProducts['rust-brown-botanical-floral-peplum-blouse'],
                ],
                'likes_count' => 342,
                'shares_count' => 64,
            ],
            // Row 1 Card 2 (+27)
            [
                'title' => 'LIMEROAD EXCLUSIVE STOR',
                'slug' => 'ankita-manot-story-2',
                'segment' => 'women',
                'curator_name' => 'Ankita Manot',
                'curator_handle' => '+27',
                'curator_avatar' => $ankitaAvatar,
                'cover_image' => 'https://images.unsplash.com/photo-1551163943-3f6a855d1153?auto=format&fit=crop&w=600&q=80',
                'style_tag' => '+27',
                'description' => 'Sunshine yellow tie-dye shirts & relaxed tops.',
                'product_ids' => [
                    $createdProducts['sunshine-yellow-tie-dye-relaxed-shirt'],
                    $createdProducts['mustard-white-bandhani-bishop-sleeve-shirt'],
                    $createdProducts['lavender-embroidered-yoke-boho-tunic-dress'],
                    $createdProducts['blue-ivory-crochet-lace-sleeveless-top'],
                ],
                'likes_count' => 289,
                'shares_count' => 51,
            ],
            // Row 1 Card 3 (+27)
            [
                'title' => 'LIMEROAD EXCLUSIVE STOR',
                'slug' => 'ankita-manot-story-3',
                'segment' => 'women',
                'curator_name' => 'Ankita Manot',
                'curator_handle' => '+27',
                'curator_avatar' => $ankitaAvatar,
                'cover_image' => 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?auto=format&fit=crop&w=600&q=80',
                'style_tag' => '+27',
                'description' => 'High-rise wide-leg denims & flared palazzos.',
                'product_ids' => [
                    $createdProducts['high-waist-ice-blue-wide-leg-palazzo-jeans'],
                    $createdProducts['maroon-drawstring-waist-linen-palazzo-pants'],
                    $createdProducts['periwinkle-blue-tailored-waistcoat-trouser-set'],
                    $createdProducts['espresso-brown-vneck-dolman-coord-set'],
                ],
                'likes_count' => 512,
                'shares_count' => 93,
            ],
            // Row 1 Card 4 (+24)
            [
                'title' => 'LIMEROAD EXCLUSIVE STOR',
                'slug' => 'ankita-manot-story-4',
                'segment' => 'women',
                'curator_name' => 'Ankita Manot',
                'curator_handle' => '+24',
                'curator_avatar' => $ankitaAvatar,
                'cover_image' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=600&q=80',
                'style_tag' => '+24',
                'description' => 'Espresso brown monochrome co-ord sets & jumpsuits.',
                'product_ids' => [
                    $createdProducts['espresso-brown-vneck-dolman-coord-set'],
                    $createdProducts['periwinkle-blue-tailored-waistcoat-trouser-set'],
                    $createdProducts['powder-blue-off-shoulder-eyelet-ruffle-top'],
                    $createdProducts['rust-brown-botanical-floral-peplum-blouse'],
                ],
                'likes_count' => 418,
                'shares_count' => 77,
            ],
            // Row 2 Card 5 (+28) — Lavender Embroidered Dress from new screenshot
            [
                'title' => 'LIMEROAD EXCLUSIVE STOR',
                'slug' => 'ankita-manot-story-5',
                'segment' => 'women',
                'curator_name' => 'Ankita Manot',
                'curator_handle' => '+28',
                'curator_avatar' => $ankitaAvatar,
                'cover_image' => 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=600&q=80',
                'style_tag' => '+28',
                'description' => 'Lavender embroidered resort tunics & summer dresses.',
                'product_ids' => [
                    $createdProducts['lavender-embroidered-yoke-boho-tunic-dress'],
                    $createdProducts['cobalt-blue-white-floral-halter-midi-dress'],
                    $createdProducts['powder-blue-off-shoulder-eyelet-ruffle-top'],
                    $createdProducts['blue-ivory-crochet-lace-sleeveless-top'],
                ],
                'likes_count' => 395,
                'shares_count' => 72,
            ],
            // Row 2 Card 6 (+22) — Rust Brown Floral Top from new screenshot
            [
                'title' => 'LIMEROAD EXCLUSIVE STOR',
                'slug' => 'ankita-manot-story-6',
                'segment' => 'women',
                'curator_name' => 'Ankita Manot',
                'curator_handle' => '+22',
                'curator_avatar' => $ankitaAvatar,
                'cover_image' => 'https://images.unsplash.com/photo-1485968579580-b6d095142e6e?auto=format&fit=crop&w=600&q=80',
                'style_tag' => '+22',
                'description' => 'Rust brown botanical floral blouses & printed tops.',
                'product_ids' => [
                    $createdProducts['rust-brown-botanical-floral-peplum-blouse'],
                    $createdProducts['mustard-white-bandhani-bishop-sleeve-shirt'],
                    $createdProducts['sunshine-yellow-tie-dye-relaxed-shirt'],
                    $createdProducts['blue-ivory-crochet-lace-sleeveless-top'],
                ],
                'likes_count' => 360,
                'shares_count' => 58,
            ],
            // Row 2 Card 7 (+19) — Powder Blue Off-Shoulder Top from new screenshot
            [
                'title' => 'LIMEROAD EXCLUSIVE STOR',
                'slug' => 'ankita-manot-story-7',
                'segment' => 'women',
                'curator_name' => 'Ankita Manot',
                'curator_handle' => '+19',
                'curator_avatar' => $ankitaAvatar,
                'cover_image' => 'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?auto=format&fit=crop&w=600&q=80',
                'style_tag' => '+19',
                'description' => 'Powder blue off-shoulder eyelet tops & bright summer dresses.',
                'product_ids' => [
                    $createdProducts['powder-blue-off-shoulder-eyelet-ruffle-top'],
                    $createdProducts['cobalt-blue-white-floral-halter-midi-dress'],
                    $createdProducts['lavender-embroidered-yoke-boho-tunic-dress'],
                    $createdProducts['sunshine-yellow-tie-dye-relaxed-shirt'],
                ],
                'likes_count' => 440,
                'shares_count' => 81,
            ],
            // Row 2 Card 8 (+25) — Maroon Drawstring Wide-Leg Trousers from new screenshot
            [
                'title' => 'LIMEROAD EXCLUSIVE STOR',
                'slug' => 'ankita-manot-story-8',
                'segment' => 'women',
                'curator_name' => 'Ankita Manot',
                'curator_handle' => '+25',
                'curator_avatar' => $ankitaAvatar,
                'cover_image' => 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=600&q=80',
                'style_tag' => '+25',
                'description' => 'Maroon drawstring wide-leg trousers & pastel palazzos.',
                'product_ids' => [
                    $createdProducts['maroon-drawstring-waist-linen-palazzo-pants'],
                    $createdProducts['high-waist-ice-blue-wide-leg-palazzo-jeans'],
                    $createdProducts['periwinkle-blue-tailored-waistcoat-trouser-set'],
                    $createdProducts['espresso-brown-vneck-dolman-coord-set'],
                ],
                'likes_count' => 520,
                'shares_count' => 94,
            ],
            // Row 3 Card 9 (+29)
            [
                'title' => 'LIMEROAD EXCLUSIVE STOR',
                'slug' => 'ankita-manot-story-9',
                'segment' => 'women',
                'curator_name' => 'Ankita Manot',
                'curator_handle' => '+29',
                'curator_avatar' => $ankitaAvatar,
                'cover_image' => 'https://images.unsplash.com/photo-1516762689617-e1cffcef479d?auto=format&fit=crop&w=600&q=80',
                'style_tag' => '+29',
                'description' => 'Blush pink cotton pyjama sets & loungewear.',
                'product_ids' => [
                    $createdProducts['blush-pink-floral-cotton-nightwear-pyjama-set'],
                    $createdProducts['espresso-brown-vneck-dolman-coord-set'],
                    $createdProducts['blue-ivory-crochet-lace-sleeveless-top'],
                    $createdProducts['sunshine-yellow-tie-dye-relaxed-shirt'],
                ],
                'likes_count' => 376,
                'shares_count' => 68,
            ],
            // Row 3 Card 10 (+20)
            [
                'title' => 'LIMEROAD EXCLUSIVE STOR',
                'slug' => 'ankita-manot-story-10',
                'segment' => 'women',
                'curator_name' => 'Ankita Manot',
                'curator_handle' => '+20',
                'curator_avatar' => $ankitaAvatar,
                'cover_image' => 'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=600&q=80',
                'style_tag' => '+20',
                'description' => 'Periwinkle blue waistcoat & wide trouser co-ord sets.',
                'product_ids' => [
                    $createdProducts['periwinkle-blue-tailored-waistcoat-trouser-set'],
                    $createdProducts['espresso-brown-vneck-dolman-coord-set'],
                    $createdProducts['high-waist-ice-blue-wide-leg-palazzo-jeans'],
                    $createdProducts['maroon-drawstring-waist-linen-palazzo-pants'],
                ],
                'likes_count' => 490,
                'shares_count' => 84,
            ],
            // Row 3 Card 11 (+12)
            [
                'title' => 'LIMEROAD EXCLUSIVE STOR',
                'slug' => 'ankita-manot-story-11',
                'segment' => 'women',
                'curator_name' => 'Ankita Manot',
                'curator_handle' => '+12',
                'curator_avatar' => $ankitaAvatar,
                'cover_image' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=600&q=80',
                'style_tag' => '+12',
                'description' => 'Mustard printed satin shirts & bishop-sleeve tops.',
                'product_ids' => [
                    $createdProducts['mustard-white-bandhani-bishop-sleeve-shirt'],
                    $createdProducts['sunshine-yellow-tie-dye-relaxed-shirt'],
                    $createdProducts['rust-brown-botanical-floral-peplum-blouse'],
                    $createdProducts['high-waist-ice-blue-wide-leg-palazzo-jeans'],
                ],
                'likes_count' => 310,
                'shares_count' => 49,
            ],
            // Row 3 Card 12 (+21)
            [
                'title' => 'LIMEROAD EXCLUSIVE STOR',
                'slug' => 'ankita-manot-story-12',
                'segment' => 'women',
                'curator_name' => 'Ankita Manot',
                'curator_handle' => '+21',
                'curator_avatar' => $ankitaAvatar,
                'cover_image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=600&q=80',
                'style_tag' => '+21',
                'description' => 'Cobalt blue porcelain floral halter midi dresses.',
                'product_ids' => [
                    $createdProducts['cobalt-blue-white-floral-halter-midi-dress'],
                    $createdProducts['lavender-embroidered-yoke-boho-tunic-dress'],
                    $createdProducts['powder-blue-off-shoulder-eyelet-ruffle-top'],
                    $createdProducts['rust-brown-botanical-floral-peplum-blouse'],
                ],
                'likes_count' => 640,
                'shares_count' => 112,
            ],
        ];

        foreach ($looksData as $look) {
            Look::create($look);
            // Call Video Products & Categories Seeder matching exact APK Video
        $this->call(VideoProductsSeeder::class);
    }

        // 5. Seed Active Coupons
        $coupons = [
            [
                'code' => 'LRNEW200',
                'title' => 'Flat ₹200 OFF on First Order',
                'description' => 'Use code LRNEW200 on orders above ₹799',
                'discount_type' => 'flat',
                'discount_value' => 200,
                'min_order_amount' => 799,
            ],
            [
                'code' => 'PREPAID15',
                'title' => '15% OFF on Prepaid Orders',
                'description' => 'Extra 15% off up to ₹400 on UPI & Card orders',
                'discount_type' => 'percent',
                'discount_value' => 15,
                'min_order_amount' => 499,
                'max_discount' => 400,
            ],
        ];

        foreach ($coupons as $c) {
            Coupon::create($c);
            // Call Video Products & Categories Seeder matching exact APK Video
        $this->call(VideoProductsSeeder::class);
    }

        // 6. Seed Sample Initial Order
        $p1 = Product::find($createdProducts['blue-ivory-crochet-lace-sleeveless-top']);
        $p2 = Product::find($createdProducts['high-waist-ice-blue-wide-leg-palazzo-jeans']);
        if ($p1 && $p2) {
            $sampleOrder = Order::create([
                'order_number' => 'LR-2026-VIP101',
                'customer_name' => 'Ananya Roy',
                'customer_phone' => '9830012345',
                'customer_email' => 'ananya.roy@example.com',
                'pincode' => '700016',
                'address' => '42B Park Street',
                'city' => 'Kolkata',
                'state' => 'West Bengal',
                'payment_method' => 'UPI',
                'payment_status' => 'Paid Online',
                'order_status' => 'Shipped',
                'subtotal_mrp' => $p1->mrp + $p2->mrp,
                'product_discount' => ($p1->mrp - $p1->price) + ($p2->mrp - $p2->price),
                'coupon_discount' => 200,
                'coupon_code' => 'LRNEW200',
                'delivery_charge' => 0,
                'total_amount' => ($p1->price + $p2->price) - 200,
            ]);

            OrderItem::create([
                'order_id' => $sampleOrder->id,
                'product_id' => $p1->id,
                'product_title' => $p1->title,
                'product_brand' => $p1->brand,
                'product_image' => $p1->image,
                'size' => 'M',
                'color' => 'Blue & Ivory',
                'price' => $p1->price,
                'mrp' => $p1->mrp,
                'quantity' => 1,
            ]);
            OrderItem::create([
                'order_id' => $sampleOrder->id,
                'product_id' => $p2->id,
                'product_title' => $p2->title,
                'product_brand' => $p2->brand,
                'product_image' => $p2->image,
                'size' => '28',
                'color' => 'Ice Blue',
                'price' => $p2->price,
                'mrp' => $p2->mrp,
                'quantity' => 1,
            ]);
            // Call Video Products & Categories Seeder matching exact APK Video
        $this->call(VideoProductsSeeder::class);
    }
        // Call Video Products & Categories Seeder matching exact APK Video
        $this->call(VideoProductsSeeder::class);
        $this->call(LimeRoadExpandedCatalogSeeder::class);
    }
}
