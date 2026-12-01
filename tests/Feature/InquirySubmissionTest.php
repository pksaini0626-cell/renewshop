<?php

namespace Tests\Feature;

use App\Enums\InquiryStatus;
use App\Enums\QualityGrade;
use App\Models\Category;
use App\Models\Inquiry;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InquirySubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_submit_product_inquiry_and_receive_whatsapp_link(): void
    {
        $category = Category::query()->create(['name' => 'Smartphones', 'is_active' => true]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'title' => 'iPhone 14 Pro 128GB',
            'sku' => 'RNS-PHN-14P',
            'brand' => 'Apple',
            'model_name' => 'iPhone 14 Pro',
            'quality_grade' => QualityGrade::GradeA,
            'price' => 64999.00,
            'stock_quantity' => 3,
            'is_active' => true,
        ]);

        $response = $this->postJson('/inquiries', [
            'product_id' => $product->id,
            'customer_name' => 'Aarav Sharma',
            'phone' => '+91 98765-43210',
            'email' => 'AARAV@EXAMPLE.IN',
            'city' => 'New Delhi',
            'state' => 'NCT of Delhi',
            'country' => 'India',
            'quantity' => 2,
            'message' => 'Please share battery health and real photos on WhatsApp.',
        ]);

        $response->assertCreated()
            ->assertJsonPath('inquiry.phone', '9876543210')
            ->assertJsonPath('inquiry.state', 'Delhi')
            ->assertJsonPath('inquiry.status', InquiryStatus::New->value)
            ->assertJsonPath('call_url', 'tel:+917900040080');

        $whatsappUrl = (string) $response->json('whatsapp_url');
        $this->assertStringStartsWith('https://wa.me/917900040080?text=', $whatsappUrl);
        $decodedText = urldecode(str_replace('https://wa.me/917900040080?text=', '', $whatsappUrl));
        $this->assertStringContainsString('iPhone 14 Pro 128GB', $decodedText);
        $this->assertStringContainsString('RNS-PHN-14P', $decodedText);
        $this->assertStringContainsString('Aarav Sharma', $decodedText);

        $this->assertDatabaseHas('inquiries', [
            'product_id' => $product->id,
            'customer_name' => 'Aarav Sharma',
            'phone' => '9876543210',
            'email' => 'aarav@example.in',
            'state' => 'Delhi',
            'quantity' => 2,
            'status' => InquiryStatus::New->value,
        ]);
    }

    public function test_web_post_with_redirect_to_whatsapp_redirects_away(): void
    {
        $response = $this->post('/inquiries', [
            'customer_name' => 'Priya Verma',
            'phone' => '9811122334',
            'message' => 'Looking for bulk renewed ThinkPads.',
            'redirect_to_whatsapp' => true,
        ]);

        $response->assertRedirect();
        $this->assertStringStartsWith('https://wa.me/917900040080?text=', (string) $response->headers->get('Location'));
        $this->assertSame(1, Inquiry::query()->count());
    }

    public function test_inquiry_rejects_invalid_phone_or_non_india_country(): void
    {
        $this->postJson('/inquiries', [
            'customer_name' => 'John Doe',
            'phone' => '1234567890',
            'country' => 'USA',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['phone', 'country']);
    }
}
