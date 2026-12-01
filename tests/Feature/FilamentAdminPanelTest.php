<?php

namespace Tests\Feature;

use App\Enums\InquiryStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ProcurementStatus;
use App\Enums\QualityGrade;
use App\Filament\Pages\ManageSiteSettings;
use App\Filament\Resources\CategoryResource\Pages\CreateCategory;
use App\Filament\Resources\OrderResource\Pages\ListOrders;
use App\Filament\Resources\ProductResource\Pages\CreateProduct;
use App\Filament\Resources\SocialLinkResource\Pages\CreateSocialLink;
use App\Filament\Widgets\OrderPipelineStats;
use App\Filament\Widgets\RenewShopOverviewStats;
use App\Models\Category;
use App\Models\Inquiry;
use App\Models\Order;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use App\Models\User;
use App\Models\Vendor;
use Database\Seeders\SiteSettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FilamentAdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'email' => 'admin@renewshop.in',
        ]);
    }

    public function test_guest_is_redirected_to_admin_login_and_admin_can_access_all_pages(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $this->seed(SiteSettingsSeeder::class);

        $category = Category::query()->create(['name' => 'Laptops', 'is_active' => true]);
        $vendor = Vendor::query()->create(['name' => 'Delhi B2B', 'city' => 'Delhi', 'state' => 'Delhi', 'is_active' => true]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'vendor_id' => $vendor->id,
            'title' => 'ThinkPad T14',
            'sku' => 'RNS-T14-01',
            'brand' => 'Lenovo',
            'model_name' => 'T14',
            'quality_grade' => QualityGrade::GradeA,
            'price' => 30000,
            'stock_quantity' => 3,
            'is_active' => true,
        ]);
        $inquiry = Inquiry::query()->create([
            'product_id' => $product->id,
            'customer_name' => 'Amit Kumar',
            'phone' => '9811122334',
            'quantity' => 1,
            'status' => InquiryStatus::New,
        ]);
        $order = Order::query()->create([
            'product_id' => $product->id,
            'vendor_id' => $vendor->id,
            'customer_name' => 'Neha Sharma',
            'customer_email' => 'neha@example.in',
            'customer_phone' => '9876543210',
            'shipping_address_line1' => 'A-12 Saket',
            'shipping_city' => 'New Delhi',
            'shipping_state' => 'Delhi',
            'shipping_pincode' => '110017',
            'quantity' => 1,
            'unit_price' => 30000,
            'total_amount' => 30000,
            'payment_method' => Order::PAYMENT_METHOD_PREPAID_ONLINE,
            'payment_status' => PaymentStatus::Pending,
            'procurement_status' => ProcurementStatus::PendingProcurement,
            'order_status' => OrderStatus::Pending,
        ]);
        $social = SocialLink::query()->firstOrFail();

        $this->actingAs($this->admin);

        foreach ([
            '/admin',
            '/admin/categories',
            '/admin/categories/create',
            "/admin/categories/{$category->id}/edit",
            '/admin/vendors',
            '/admin/vendors/create',
            "/admin/vendors/{$vendor->id}",
            "/admin/vendors/{$vendor->id}/edit",
            '/admin/products',
            '/admin/products/create',
            "/admin/products/{$product->id}/edit",
            '/admin/inquiries',
            '/admin/inquiries/create',
            "/admin/inquiries/{$inquiry->id}",
            "/admin/inquiries/{$inquiry->id}/edit",
            '/admin/orders',
            '/admin/orders/create',
            "/admin/orders/{$order->id}",
            "/admin/orders/{$order->id}/edit",
            '/admin/social-links',
            '/admin/social-links/create',
            "/admin/social-links/{$social->id}/edit",
            '/admin/site-settings',
        ] as $url) {
            $this->get($url)->assertOk();
        }

        Livewire::test(RenewShopOverviewStats::class)->assertOk();
        Livewire::test(OrderPipelineStats::class)->assertOk();
    }

    public function test_can_create_category_product_and_social_link_via_filament_resources(): void
    {
        $this->actingAs($this->admin);

        $vendor = Vendor::query()->create(['name' => 'Karol Bagh B2B', 'is_active' => true]);

        Livewire::test(CreateCategory::class)
            ->fillForm([
                'name' => 'Renewed Tablets',
                'slug' => 'renewed-tablets',
                'sort_order' => 2,
                'is_active' => true,
                'meta_title' => 'Buy Renewed Tablets in India | RenewShop',
                'robots' => 'index, follow',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $category = Category::query()->where('slug', 'renewed-tablets')->firstOrFail();

        Livewire::test(CreateProduct::class)
            ->fillForm([
                'category_id' => $category->id,
                'vendor_id' => $vendor->id,
                'title' => 'Apple iPad Air 5th Gen',
                'slug' => 'apple-ipad-air-5th-gen',
                'sku' => 'RNS-IPAD-AIR5',
                'brand' => 'Apple',
                'model_name' => 'iPad Air 5',
                'stock_quantity' => 4,
                'is_featured' => true,
                'is_active' => true,
                'quality_grade' => QualityGrade::GradeA->value,
                'warranty_months' => 6,
                'price' => 42999,
                'compare_at_price' => 59900,
                'specs' => [
                    'Processor' => 'Apple M1',
                    'Storage' => '64GB',
                ],
                'meta_title' => 'Apple iPad Air 5 Renewed | RenewShop India',
                'robots' => 'index, follow',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('products', [
            'slug' => 'apple-ipad-air-5th-gen',
            'vendor_id' => $vendor->id,
            'sku' => 'RNS-IPAD-AIR5',
        ]);

        Livewire::test(CreateSocialLink::class)
            ->fillForm([
                'platform' => 'instagram',
                'label' => 'Instagram',
                'url' => 'https://instagram.com/renewshop.in',
                'sort_order' => 1,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('social_links', [
            'platform' => 'instagram',
            'is_active' => true,
        ]);
    }

    public function test_order_prepaid_procurement_and_dispatch_workflow_actions(): void
    {
        $this->actingAs($this->admin);

        $category = Category::query()->create(['name' => 'Laptops', 'is_active' => true]);
        $vendor = Vendor::query()->create(['name' => 'Delhi Hub Vendor', 'is_active' => true]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'vendor_id' => $vendor->id,
            'title' => 'Dell Latitude 5420',
            'sku' => 'RNS-5420',
            'brand' => 'Dell',
            'model_name' => 'Latitude 5420',
            'quality_grade' => QualityGrade::Superb,
            'price' => 27500,
            'stock_quantity' => 2,
            'is_active' => true,
        ]);

        $order = Order::query()->create([
            'product_id' => $product->id,
            'vendor_id' => $vendor->id,
            'customer_name' => 'Karan Malhotra',
            'customer_email' => 'karan@example.in',
            'customer_phone' => '9810098100',
            'shipping_address_line1' => '22 Rajouri Garden',
            'shipping_city' => 'New Delhi',
            'shipping_state' => 'Delhi',
            'shipping_pincode' => '110027',
            'quantity' => 1,
            'unit_price' => 27500,
            'total_amount' => 27500,
            'payment_method' => Order::PAYMENT_METHOD_PREPAID_ONLINE,
            'payment_status' => PaymentStatus::Pending,
            'procurement_status' => ProcurementStatus::PendingProcurement,
            'order_status' => OrderStatus::Pending,
        ]);

        // Dispatch is hidden until prepaid is verified and procurement is ReadyToShip
        Livewire::test(ListOrders::class)
            ->assertTableActionHidden('dispatch_order', $order)
            ->callTableAction('verify_prepaid', $order, data: [
                'payment_reference' => 'UTR1234567890',
                'paid_at' => now()->format('Y-m-d H:i:s'),
            ])
            ->assertHasNoTableActionErrors();

        $order->refresh();
        $this->assertSame(PaymentStatus::Paid, $order->payment_status);
        $this->assertSame(OrderStatus::Confirmed, $order->order_status);

        Livewire::test(ListOrders::class)
            ->callTableAction('update_procurement', $order, data: [
                'vendor_id' => $vendor->id,
                'procurement_status' => ProcurementStatus::ReadyToShip->value,
            ])
            ->assertHasNoTableActionErrors();

        $order->refresh();
        $this->assertTrue($order->canBeDispatched());

        Livewire::test(ListOrders::class)
            ->assertTableActionVisible('dispatch_order', $order)
            ->callTableAction('dispatch_order', $order, data: [
                'courier_name' => 'Delhi Hub Self-Dispatch',
                'tracking_number' => 'DLH-998877',
            ])
            ->assertHasNoTableActionErrors();

        $order->refresh();
        $this->assertSame(OrderStatus::Shipped, $order->order_status);
        $this->assertSame('DLH-998877', $order->tracking_number);
    }

    public function test_manage_site_settings_page_saves_contact_and_seo_defaults(): void
    {
        $this->seed(SiteSettingsSeeder::class);
        $this->actingAs($this->admin);

        Livewire::test(ManageSiteSettings::class)
            ->fillForm([
                'brand_name' => 'RenewShop',
                'brand_tagline' => 'Certified Renewed Tech from Delhi',
                'base_city' => 'Delhi',
                'base_country' => 'India',
                'whatsapp_number' => '+91 7900040080',
                'call_number' => '7900040080',
                'support_email' => 'care@renewshop.in',
                'prepaid_notice' => '100% Prepaid Only. No COD.',
                'seo_default_title' => 'RenewShop India - Renewed Tech',
                'seo_default_description' => 'Renewed laptops, tablets & smartphones.',
                'seo_default_og_image' => '/images/og.jpg',
                'seo_default_robots' => 'index, follow',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('7900040080', SiteSetting::getValue('whatsapp_number'));
        $this->assertSame('care@renewshop.in', SiteSetting::getValue('support_email'));
        $this->assertSame('RenewShop India - Renewed Tech', SiteSetting::getValue('seo_default_title'));
    }
}
