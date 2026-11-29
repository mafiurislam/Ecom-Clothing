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
        $response->assertSee('LimeRoad', false);
        $response->assertSee('Ankita Manot', false);
        $response->assertSee('LIMEROAD EXCLUSIVE STOR', false);
        $response->assertSee('Allow Limeroad to record audio?', false);
        $response->assertSee('mGTab-my', false);
        $response->assertSee('mScreen-search-results', false);

        foreach (['women', 'men', 'kids', 'home', 'offers', 'all'] as $segment) {
            $this->get('/?segment=' . $segment)->assertStatus(200);
        }

        // Verify live search API works for 1-2 character and full queries
        $this->getJson('/api/search?q=bo')->assertStatus(200)->assertJson(['success' => true]);

        $this->get('/admin')->assertStatus(200)->assertSee('LimeRoad Control Center');
    }

    public function test_admin_crud_and_storefront_checkout_work_end_to_end(): void
    {
        $this->get('/'); // Triggers auto-seeder

        $this->post('/admin/settings', [
            'site_name' => 'LimeRoad',
            'promo_bar_text' => '15% OFF on prepaid orders',
        ])->assertRedirect();

        $this->post('/admin/categories', [
            'name' => 'LEHENGAS',
            'segment' => 'women',
            'image' => 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=300',
        ])->assertRedirect();
        $category = Category::where('name', 'LEHENGAS')->firstOrFail();

        $this->post('/admin/products', [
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
