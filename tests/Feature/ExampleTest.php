<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_limeroad_home_and_segments_render_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('MDX Fashion', false);
        $response->assertSee('অঙ্কিতা মানোত', false);
        $response->assertSee('এমডিএক্স এক্সক্লুসিভ স্টোর', false);
        $response->assertSee('এমডিএক্স ফ্যাশনকে অডিও রেকর্ড করার অনুমতি দেবেন?', false);
        $response->assertSee('mGTab-my', false);
        $response->assertSee('mScreen-search-results', false);

        foreach (['women', 'men', 'kids', 'home', 'offers', 'all'] as $segment) {
            $this->get('/?segment=' . $segment)->assertStatus(200);
        }

        // Verify category voice/text searches ("শুজ", "ওম্যান", "বয়েজ", "কিডস") return exact category/segment products
        $shoesRes = $this->getJson('/api/search?q=শুজ')->assertStatus(200)->assertJson(['success' => true]);
        $shoesProds = $shoesRes->json('products');
        $this->assertNotEmpty($shoesProds);
        foreach ($shoesProds as $sp) {
            $this->assertStringContainsString('footwear', $sp['category']['slug']);
        }

        $womenRes = $this->getJson('/api/search?q=ওম্যান')->assertStatus(200)->assertJson(['success' => true]);
        $womenProds = $womenRes->json('products');
        $this->assertNotEmpty($womenProds);
        foreach ($womenProds as $wp) {
            $this->assertEquals('women', $wp['segment']);
        }

        $boysRes = $this->getJson('/api/search?q=বয়েজ')->assertStatus(200)->assertJson(['success' => true]);
        $boysProds = $boysRes->json('products');
        $this->assertNotEmpty($boysProds);
        foreach ($boysProds as $bp) {
            $this->assertEquals('kids', $bp['segment']);
        }

        $kidsRes = $this->getJson('/api/search?q=কিডস')->assertStatus(200)->assertJson(['success' => true]);
        $kidsProds = $kidsRes->json('products');
        $this->assertNotEmpty($kidsProds);
        foreach ($kidsProds as $kp) {
            $this->assertEquals('kids', $kp['segment']);
        }

        // Verify 1-2 character prefix search works for Bengali & English queries
        foreach (['শু', 'শা', 'কু', 'ব', 'কি', 'ও', 'bo', 'sh', 'sa', 'ku'] as $prefix) {
            $pRes = $this->getJson('/api/search?q=' . urlencode($prefix))->assertStatus(200)->assertJson(['success' => true]);
            $this->assertNotEmpty($pRes->json('products'), "Prefix {$prefix} should return matching products");
        }

        // Verify admin login page renders
        $this->get('/admin/login')->assertStatus(200);
    }

    public function test_admin_crud_and_storefront_checkout_work_end_to_end(): void
    {
        $this->get('/'); // Triggers auto-seeder

        $this->withSession(['is_admin_authenticated' => true])->post('/admin/settings', [
            'site_name' => 'MDX Fashion',
            'promo_bar_text' => 'অনলাইন পেমেন্টে অতিরিক্ত ১৫% ছাড়',
        ])->assertRedirect();

        $this->withSession(['is_admin_authenticated' => true])->post('/admin/categories', [
            'name' => 'LEHENGAS',
            'segment' => 'women',
            'image' => 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=300',
        ])->assertRedirect();
        $category = Category::where('name', 'LEHENGAS')->firstOrFail();

        $this->withSession(['is_admin_authenticated' => true])->post('/admin/products', [
            'title' => 'Designer Bridal Velvet Lehenga',
            'brand' => 'SOCH',
            'category_id' => $category->id,
            'price' => 1499,
            'mrp' => 4999,
            'image' => 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=700',
        ])->assertRedirect();

        $products = Product::take(2)->get();
        $orderRes = $this->postJson('/api/orders', [
            'customer_name' => 'Simran Fashion',
            'customer_phone' => '9876543210',
            'pincode' => '700001',
            'address' => '12 Park Street',
            'city' => 'Kolkata',
            'state' => 'West Bengal',
            'payment_method' => 'COD',
            'coupon_code' => 'LRNEW200',
            'items' => [
                ['id' => $products[0]->id, 'quantity' => 1, 'size' => 'M', 'color' => 'Default'],
            ],
        ]);
        $orderRes->assertStatus(200)->assertJson(['success' => true]);
    }
}
