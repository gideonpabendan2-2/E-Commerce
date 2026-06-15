<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /**
     * Test the Bantuan page.
     */
    public function test_bantuan_page_returns_successful_response(): void
    {
        $response = $this->get('/bantuan');

        $response->assertStatus(200);
        $response->assertSee('Ada yang Bisa Kami Bantu?');
        $response->assertSee('FAQ');
    }

    /**
     * Test the Tentang Kami (About) page.
     */
    public function test_about_page_returns_successful_response(): void
    {
        $response = $this->get('/tentang-kami');

        $response->assertStatus(200);
        $response->assertSee('Mengenal ShopPro');
        $response->assertSee('Alexander Wright');
    }

    /**
     * Test the Product Detail page.
     */
    public function test_product_detail_page_returns_successful_response(): void
    {
        $product = \App\Models\Product::first();
        if (!$product) {
            $category = \App\Models\Category::first() ?? \App\Models\Category::create(['name' => 'Elektronik', 'slug' => 'elektronik']);
            $product = \App\Models\Product::create([
                'sku' => 'TEST-001',
                'name' => 'Test Product',
                'slug' => 'test-product',
                'description' => 'Test Description',
                'price' => 99.00,
                'stock' => 10,
                'category_id' => $category->id,
                'is_active' => true,
            ]);
        }

        $response = $this->get('/product/' . $product->slug);

        $response->assertStatus(200);
        $response->assertSee($product->name);
        $response->assertSee('Tambah ke Keranjang');
    }
}
