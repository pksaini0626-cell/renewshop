<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ProcurementStatus;
use App\Enums\QualityGrade;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderSubmissionTest extends TestCase
{
    use RefreshDatabase;

    private function createActiveProduct(int $stock = 4, float $price = 25000.00): Product
    {
        $category = Category::query()->create(['name' => 'Tablets', 'is_active' => true]);
        $vendor = Vendor::query()->create(['name' => 'Delhi Tech B2B', 'is_active' => true]);

        return Product::query()->create([
            'category_id' => $category->id,
            'vendor_id' => $vendor->id,
            'title' => 'Samsung Galaxy Tab S8',
            'sku' => 'RNS-TAB-S8-'.$stock.'-'.(int) $price,
            'brand' => 'Samsung',
            'model_name' => 'Galaxy Tab S8',
            'quality_grade' => QualityGrade::Superb,
            'price' => $price,
            'stock_quantity' => $stock,
            'is_active' => true,
        ]);
    }

    public function test_prepaid_order_calculates_totals_server_side_and_generates_whatsapp_summary(): void
    {
        $product = $this->createActiveProduct(stock: 5, price: 24500.00);

        $response = $this->postJson('/orders', [
            'product_id' => $product->id,
            'customer_name' => 'Rohan Mehta',
            'customer_email' => 'rohan@example.in',
            'customer_phone' => '+91 9899001122',
            'shipping_address_line1' => 'B-14 Connaught Place',
            'shipping_address_line2' => 'Near Metro Gate 2',
            'shipping_city' => 'New Delhi',
            'shipping_state' => 'New Delhi',
            'shipping_pincode' => '110001',
            'country' => 'India',
            'quantity' => 2,
            // Tampered client totals must be completely ignored
            'unit_price' => 1.00,
            'total_amount' => 2.00,
        ]);

        $response->assertCreated()
            ->assertJsonPath('order.unit_price', 24500)
            ->assertJsonPath('order.total_amount', 49000)
            ->assertJsonPath('order.payment_method', Order::PAYMENT_METHOD_PREPAID_ONLINE)
            ->assertJsonPath('order.payment_status', PaymentStatus::Pending->value)
            ->assertJsonPath('order.procurement_status', ProcurementStatus::PendingProcurement->value)
            ->assertJsonPath('order.order_status', OrderStatus::Pending->value)
            ->assertJsonPath('order.shipping_state', 'Delhi')
            ->assertJsonPath('order.shipping_pincode', '110001')
            ->assertJsonPath('call_url', 'tel:+917900040080');

        $orderNumber = (string) $response->json('order.order_number');
        $this->assertStringStartsWith('RNS-', $orderNumber);

        $whatsappUrl = (string) $response->json('whatsapp_url');
        $this->assertStringStartsWith('https://wa.me/917900040080?text=', $whatsappUrl);
        $decoded = urldecode(str_replace('https://wa.me/917900040080?text=', '', $whatsappUrl));
        $this->assertStringContainsString($orderNumber, $decoded);
        $this->assertStringContainsString('49,000.00', $decoded);
        $this->assertStringContainsString('100% Prepaid Only (No COD)', $decoded);

        $this->assertDatabaseHas('orders', [
            'order_number' => $orderNumber,
            'product_id' => $product->id,
            'vendor_id' => $product->vendor_id,
            'customer_phone' => '9899001122',
            'shipping_state' => 'Delhi',
            'shipping_pincode' => '110001',
            'unit_price' => 24500.00,
            'total_amount' => 49000.00,
            'payment_method' => Order::PAYMENT_METHOD_PREPAID_ONLINE,
            'payment_status' => PaymentStatus::Pending->value,
            'procurement_status' => ProcurementStatus::PendingProcurement->value,
            'order_status' => OrderStatus::Pending->value,
        ]);
    }

    public function test_order_rejects_cod_and_non_indian_shipping_details(): void
    {
        $product = $this->createActiveProduct(stock: 3, price: 30000.00);

        $this->postJson('/orders', [
            'product_id' => $product->id,
            'customer_name' => 'Vikram',
            'customer_email' => 'vikram@example.com',
            'customer_phone' => '12345',
            'shipping_address_line1' => '123 Main Street',
            'shipping_city' => 'Austin',
            'shipping_state' => 'Texas',
            'shipping_pincode' => '012345',
            'country' => 'USA',
            'quantity' => 1,
            'payment_method' => 'cod',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'customer_phone',
                'shipping_state',
                'shipping_pincode',
                'country',
                'payment_method',
            ]);
    }

    public function test_order_rejects_out_of_stock_or_excess_quantity(): void
    {
        $product = $this->createActiveProduct(stock: 1, price: 30000.00);

        $this->postJson('/orders', [
            'product_id' => $product->id,
            'customer_name' => 'Neha Gupta',
            'customer_email' => 'neha@example.in',
            'customer_phone' => '9810011223',
            'shipping_address_line1' => '15 MG Road',
            'shipping_city' => 'Bengaluru',
            'shipping_state' => 'Karnataka',
            'shipping_pincode' => '560001',
            'quantity' => 2,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['quantity']);
    }
}
