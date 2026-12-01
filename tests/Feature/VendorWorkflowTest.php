<?php

namespace Tests\Feature;

use App\Enums\QualityGrade;
use App\Models\Category;
use App\Models\Inquiry;
use App\Models\Product;
use App\Models\User;
use App\Models\Vendor;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VendorWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_vendor_user_can_access_vendor_panel_but_not_admin_panel(): void
    {
        $vendor = Vendor::create([
            'name' => 'Alpha Tech',
            'company_name' => 'Alpha Tech Pvt Ltd',
            'is_active' => true,
        ]);

        $vendorUser = User::factory()->create([
            'role' => User::ROLE_VENDOR,
            'vendor_id' => $vendor->id,
        ]);

        $adminUser = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $adminPanel = Filament::getPanel('admin');
        $vendorPanel = Filament::getPanel('vendor');

        $this->assertTrue($vendorUser->canAccessPanel($vendorPanel));
        $this->assertFalse($vendorUser->canAccessPanel($adminPanel));

        $this->assertTrue($adminUser->canAccessPanel($adminPanel));
        $this->assertFalse($adminUser->canAccessPanel($vendorPanel));
    }

    public function test_vendor_product_and_inquiry_isolation_and_lead_attribution(): void
    {
        $category = Category::create([
            'name' => 'Laptops',
            'slug' => 'laptops',
            'is_active' => true,
        ]);

        $vendorA = Vendor::create(['name' => 'Vendor A', 'is_active' => true]);
        $vendorB = Vendor::create(['name' => 'Vendor B', 'is_active' => true]);

        $userA = User::factory()->create(['role' => User::ROLE_VENDOR, 'vendor_id' => $vendorA->id]);

        $productA = Product::create([
            'category_id' => $category->id,
            'vendor_id' => $vendorA->id,
            'title' => 'ThinkPad T14',
            'sku' => 'TP-T14-A',
            'brand' => 'Lenovo',
            'model_name' => 'T14',
            'quality_grade' => QualityGrade::GradeA,
            'warranty_months' => 6,
            'price' => 32000,
            'stock_quantity' => 5,
            'is_active' => true,
        ]);

        $productB = Product::create([
            'category_id' => $category->id,
            'vendor_id' => $vendorB->id,
            'title' => 'MacBook Pro',
            'sku' => 'MBP-B',
            'brand' => 'Apple',
            'model_name' => 'Pro',
            'quality_grade' => QualityGrade::GradeA,
            'warranty_months' => 6,
            'price' => 65000,
            'stock_quantity' => 2,
            'is_active' => true,
        ]);

        // Inquiry auto-populates vendor_id from product
        $inquiryA = Inquiry::create([
            'product_id' => $productA->id,
            'customer_name' => 'Rahul',
            'phone' => '9876543210',
            'quantity' => 1,
        ]);

        $inquiryB = Inquiry::create([
            'product_id' => $productB->id,
            'customer_name' => 'Priya',
            'phone' => '9876543211',
            'quantity' => 2,
        ]);

        $this->assertSame($vendorA->id, $inquiryA->vendor_id);
        $this->assertSame($vendorB->id, $inquiryB->vendor_id);

        // Policy isolation
        $this->assertTrue($userA->can('view', $productA));
        $this->assertTrue($userA->can('update', $productA));
        $this->assertTrue($userA->can('delete', $productA));

        $this->assertFalse($userA->can('view', $productB));
        $this->assertFalse($userA->can('update', $productB));
        $this->assertFalse($userA->can('delete', $productB));

        $this->assertTrue($userA->can('view', $inquiryA));
        $this->assertFalse($userA->can('view', $inquiryB));
        $this->assertFalse($userA->can('update', $inquiryA));

        // Local scope isolation
        $this->assertSame([$productA->id], Product::query()->ownedBy($userA)->pluck('id')->all());
        $this->assertSame([$inquiryA->id], Inquiry::query()->ownedBy($userA)->pluck('id')->all());
    }
}
