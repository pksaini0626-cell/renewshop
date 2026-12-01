<?php

namespace Tests\Feature;

use App\Enums\QualityGrade;
use App\Models\Category;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use App\Models\Vendor;
use Database\Seeders\SiteSettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogAndSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_exposes_default_contact_active_social_links_and_catalog_items(): void
    {
        $this->seed(SiteSettingsSeeder::class);

        $laptops = Category::query()->create([
            'name' => 'Renewed Laptops',
            'slug' => 'renewed-laptops',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $hiddenCategory = Category::query()->create([
            'name' => 'Archived Accessories',
            'slug' => 'archived-accessories',
            'sort_order' => 2,
            'is_active' => false,
        ]);

        $vendor = Vendor::query()->create([
            'name' => 'Nehru Place Wholesale',
            'city' => 'Delhi',
            'state' => 'Delhi',
            'is_active' => true,
        ]);

        Product::query()->create([
            'category_id' => $laptops->id,
            'vendor_id' => $vendor->id,
            'title' => 'Lenovo ThinkPad T14 Gen 2',
            'sku' => 'RNS-LTP-001',
            'brand' => 'Lenovo',
            'model_name' => 'ThinkPad T14 Gen 2',
            'quality_grade' => QualityGrade::GradeA,
            'warranty_months' => 6,
            'price' => 32999.00,
            'compare_at_price' => 54999.00,
            'stock_quantity' => 5,
            'is_featured' => true,
            'is_active' => true,
        ]);

        Product::query()->create([
            'category_id' => $hiddenCategory->id,
            'title' => 'Hidden Dock',
            'sku' => 'RNS-ACC-999',
            'brand' => 'Dell',
            'model_name' => 'WD19',
            'quality_grade' => QualityGrade::Good,
            'price' => 4999.00,
            'stock_quantity' => 3,
            'is_featured' => true,
            'is_active' => true,
        ]);

        $response = $this->getJson('/');

        $response->assertOk()
            ->assertJsonPath('contact.whatsapp_number', '7900040080')
            ->assertJsonPath('contact.call_number', '7900040080')
            ->assertJsonPath('contact.call_url', 'tel:+917900040080')
            ->assertJsonPath('contact.base_city', 'Delhi')
            ->assertJsonPath('contact.base_country', 'India')
            ->assertJsonPath('contact.prepaid_only', true)
            ->assertJsonCount(0, 'social_links')
            ->assertJsonCount(1, 'categories')
            ->assertJsonCount(1, 'featured_products')
            ->assertJsonPath('featured_products.0.slug', 'lenovo-thinkpad-t14-gen-2')
            ->assertJsonMissingPath('featured_products.0.vendor_id');

        $this->assertStringStartsWith('https://wa.me/917900040080', $response->json('contact.whatsapp_url'));
    }

    public function test_activating_social_link_and_updating_site_settings_invalidates_cache(): void
    {
        $this->seed(SiteSettingsSeeder::class);

        // Warm cache
        $this->getJson('/')->assertJsonCount(0, 'social_links');

        $instagram = SocialLink::query()->where('platform', 'instagram')->firstOrFail();
        $instagram->update([
            'url' => 'https://instagram.com/renewshop.in',
            'is_active' => true,
        ]);

        // Even if active, an empty URL stays hidden
        SocialLink::query()->where('platform', 'facebook')->update([
            'url' => '',
            'is_active' => true,
        ]);

        SiteSetting::setValue('whatsapp_number', '+91 9811122333');

        $response = $this->getJson('/');

        $response->assertOk()
            ->assertJsonCount(1, 'social_links')
            ->assertJsonPath('social_links.0.platform', 'instagram')
            ->assertJsonPath('social_links.0.url', 'https://instagram.com/renewshop.in')
            ->assertJsonPath('contact.whatsapp_number', '9811122333');

        $this->assertStringStartsWith('https://wa.me/919811122333', $response->json('contact.whatsapp_url'));
    }

    public function test_catalog_filtering_sorting_pagination_and_inactive_404s(): void
    {
        $laptops = Category::query()->create(['name' => 'Laptops', 'is_active' => true]);
        $tablets = Category::query()->create(['name' => 'Tablets', 'is_active' => true]);
        $inactiveCategory = Category::query()->create(['name' => 'Monitors', 'is_active' => false]);

        $dell = Product::query()->create([
            'category_id' => $laptops->id,
            'title' => 'Dell Latitude 7420',
            'sku' => 'SKU-DELL-1',
            'brand' => 'Dell',
            'model_name' => 'Latitude 7420',
            'quality_grade' => QualityGrade::GradeA,
            'price' => 28000,
            'stock_quantity' => 4,
            'is_active' => true,
        ]);

        Product::query()->create([
            'category_id' => $laptops->id,
            'title' => 'Apple MacBook Air M1',
            'sku' => 'SKU-APL-1',
            'brand' => 'Apple',
            'model_name' => 'MacBook Air M1',
            'quality_grade' => QualityGrade::Superb,
            'price' => 52000,
            'stock_quantity' => 0,
            'is_active' => true,
        ]);

        Product::query()->create([
            'category_id' => $tablets->id,
            'title' => 'Apple iPad Pro 11',
            'sku' => 'SKU-IPAD-1',
            'brand' => 'Apple',
            'model_name' => 'iPad Pro 11',
            'quality_grade' => QualityGrade::GradeA,
            'price' => 41000,
            'stock_quantity' => 2,
            'is_active' => true,
        ]);

        $inactiveProduct = Product::query()->create([
            'category_id' => $laptops->id,
            'title' => 'Draft Laptop',
            'sku' => 'SKU-DRAFT-1',
            'brand' => 'HP',
            'model_name' => 'EliteBook',
            'quality_grade' => QualityGrade::Good,
            'price' => 20000,
            'stock_quantity' => 2,
            'is_active' => false,
        ]);

        // Filter by brand=Apple & in_stock=1 & sort=price_asc
        $response = $this->getJson('/products?brand=Apple&in_stock=1&sort=price_asc');
        $response->assertOk()
            ->assertJsonCount(1, 'products.data')
            ->assertJsonPath('products.data.0.sku', 'SKU-IPAD-1');

        // Filter by price range and search query
        $this->getJson('/products?q=Latitude&min_price=25000&max_price=30000')
            ->assertOk()
            ->assertJsonCount(1, 'products.data')
            ->assertJsonPath('products.data.0.slug', $dell->slug);

        // Category endpoint
        $this->getJson("/categories/{$laptops->slug}?sort=price_desc")
            ->assertOk()
            ->assertJsonPath('category.slug', $laptops->slug)
            ->assertJsonPath('products.data.0.sku', 'SKU-APL-1')
            ->assertJsonPath('products.data.1.sku', 'SKU-DELL-1');

        // Product detail endpoint
        $this->getJson("/products/{$dell->slug}")
            ->assertOk()
            ->assertJsonPath('product.sku', 'SKU-DELL-1')
            ->assertJsonPath('product.prepaid_only', true);

        // Inactive category / product 404
        $this->getJson("/categories/{$inactiveCategory->slug}")->assertNotFound();
        $this->getJson("/products/{$inactiveProduct->slug}")->assertNotFound();
    }
}
