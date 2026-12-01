<?php

namespace Tests\Feature;

use App\Enums\QualityGrade;
use App\Models\Category;
use App\Models\Product;
use App\Models\SocialLink;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_and_category_seo_payload_and_json_ld_schemas(): void
    {
        SocialLink::query()->create([
            'platform' => 'instagram',
            'url' => 'https://instagram.com/renewshop',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        SocialLink::query()->create([
            'platform' => 'facebook',
            'url' => 'https://facebook.com/renewshop',
            'sort_order' => 2,
            'is_active' => false,
        ]);

        $category = Category::query()->create([
            'name' => 'Renewed Laptops',
            'slug' => 'renewed-laptops',
            'is_active' => true,
            'meta_title' => 'Buy Renewed Laptops in India | RenewShop',
            'meta_description' => 'Certified renewed business laptops from Delhi.',
            'robots' => 'index, follow',
        ]);

        $product = Product::query()->create([
            'category_id' => $category->id,
            'title' => 'HP EliteBook 840 G8',
            'slug' => 'hp-elitebook-840-g8',
            'sku' => 'RNS-HP-840G8',
            'brand' => 'HP',
            'model_name' => 'EliteBook 840 G8',
            'quality_grade' => QualityGrade::GradeA,
            'warranty_months' => 6,
            'images' => ['products/hp-840-g8.jpg'],
            'price' => 36500.00,
            'stock_quantity' => 4,
            'is_active' => true,
            'meta_title' => 'HP EliteBook 840 G8 Renewed | RenewShop India',
            'og_title' => 'HP EliteBook 840 G8 - Grade A Renewed',
            'robots' => 'index, follow',
        ]);

        // Category SEO check
        $this->getJson("/categories/{$category->slug}")
            ->assertOk()
            ->assertJsonPath('seo.meta_title', 'Buy Renewed Laptops in India | RenewShop')
            ->assertJsonPath('seo.robots', 'index, follow')
            ->assertJsonPath('seo.json_ld.0.address.addressLocality', 'Delhi')
            ->assertJsonPath('seo.json_ld.0.sameAs.0', 'https://instagram.com/renewshop')
            ->assertJsonCount(1, 'seo.json_ld.0.sameAs');

        // Product SEO + JSON-LD check
        $productResponse = $this->getJson("/products/{$product->slug}")
            ->assertOk()
            ->assertJsonPath('seo.meta_title', 'HP EliteBook 840 G8 Renewed | RenewShop India')
            ->assertJsonPath('seo.og_title', 'HP EliteBook 840 G8 - Grade A Renewed')
            ->assertJsonPath('seo.og_type', 'product')
            ->assertJsonPath('seo.robots', 'index, follow');

        $jsonLd = $productResponse->json('seo.json_ld');
        $this->assertCount(3, $jsonLd);
        $this->assertSame(['Organization', 'LocalBusiness'], $jsonLd[0]['@type']);
        $this->assertSame('BreadcrumbList', $jsonLd[1]['@type']);
        $this->assertSame('Product', $jsonLd[2]['@type']);
        $this->assertSame('INR', $jsonLd[2]['offers']['priceCurrency']);
        $this->assertSame('36500.00', $jsonLd[2]['offers']['price']);
        $this->assertSame('https://schema.org/InStock', $jsonLd[2]['offers']['availability']);
        $this->assertSame('https://schema.org/RefurbishedCondition', $jsonLd[2]['itemCondition']);

        // Search results page should set noindex, follow
        $this->getJson('/products?q=elitebook')
            ->assertOk()
            ->assertJsonPath('seo.robots', 'noindex, follow');
    }

    public function test_sitemap_xml_and_robots_txt_respect_active_and_noindex_rules(): void
    {
        $visibleCategory = Category::query()->create([
            'name' => 'Laptops',
            'slug' => 'laptops',
            'is_active' => true,
        ]);

        $noindexCategory = Category::query()->create([
            'name' => 'Hidden SEO Category',
            'slug' => 'hidden-seo-category',
            'is_active' => true,
            'robots' => 'noindex, follow',
        ]);

        Product::query()->create([
            'category_id' => $visibleCategory->id,
            'title' => 'ThinkPad X1 Carbon',
            'slug' => 'thinkpad-x1-carbon',
            'sku' => 'RNS-X1C',
            'brand' => 'Lenovo',
            'model_name' => 'X1 Carbon',
            'quality_grade' => QualityGrade::GradeA,
            'price' => 45000,
            'stock_quantity' => 2,
            'is_active' => true,
        ]);

        Product::query()->create([
            'category_id' => $visibleCategory->id,
            'title' => 'Noindex Device',
            'slug' => 'noindex-device',
            'sku' => 'RNS-NOIDX',
            'brand' => 'Dell',
            'model_name' => 'Noindex',
            'quality_grade' => QualityGrade::Good,
            'price' => 15000,
            'stock_quantity' => 1,
            'is_active' => true,
            'robots' => 'noindex, nofollow',
        ]);

        Product::query()->create([
            'category_id' => $visibleCategory->id,
            'title' => 'Inactive Device',
            'slug' => 'inactive-device',
            'sku' => 'RNS-INACT',
            'brand' => 'Dell',
            'model_name' => 'Inactive',
            'quality_grade' => QualityGrade::Good,
            'price' => 15000,
            'stock_quantity' => 1,
            'is_active' => false,
        ]);

        $sitemapResponse = $this->get('/sitemap.xml');
        $sitemapResponse->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

        $xml = $sitemapResponse->getContent();
        $this->assertStringContainsString('/categories/laptops', $xml);
        $this->assertStringContainsString('/products/thinkpad-x1-carbon', $xml);
        $this->assertStringNotContainsString('/categories/hidden-seo-category', $xml);
        $this->assertStringNotContainsString('/products/noindex-device', $xml);
        $this->assertStringNotContainsString('/products/inactive-device', $xml);

        $robotsResponse = $this->get('/robots.txt');
        $robotsResponse->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8');

        $robots = $robotsResponse->getContent();
        $this->assertStringContainsString('Disallow: /admin', $robots);
        $this->assertStringContainsString('Sitemap: ', $robots);
        $this->assertStringContainsString('/sitemap.xml', $robots);
    }
}
