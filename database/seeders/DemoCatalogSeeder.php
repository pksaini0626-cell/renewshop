<?php

namespace Database\Seeders;

use App\Enums\QualityGrade;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DemoCatalogSeeder extends Seeder
{
    /**
     * Seed demo categories and refurbished tech products.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Laptops',
                'slug' => 'laptops',
                'description' => 'Certified refurbished business and ultrabook laptops tested for battery, display, and thermal performance.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Smartphones',
                'slug' => 'smartphones',
                'description' => 'Unlocked refurbished flagship smartphones with verified battery health and 12-month warranty.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Monitors',
                'slug' => 'monitors',
                'description' => 'Color-accurate refurbished IPS and 4K displays for home offices and studios.',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Workstations',
                'slug' => 'workstations',
                'description' => 'Enterprise-grade desktops and mini PCs rebuilt for reliability.',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Accessories',
                'slug' => 'accessories',
                'description' => 'Refurbished docks, keyboards, and certified chargers.',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        $categoryMap = [];
        foreach ($categories as $cat) {
            $record = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
            $categoryMap[$cat['slug']] = $record->id;
        }

        $products = [
            [
                'category_id' => $categoryMap['laptops'],
                'title' => 'Apple MacBook Pro 14" M2 Pro (16GB / 512GB)',
                'slug' => 'apple-macbook-pro-14-m2-pro-16gb-512gb',
                'sku' => 'RNW-MBP14-M2P-512',
                'brand' => 'Apple',
                'model_name' => 'MacBook Pro 14-inch (2023)',
                'quality_grade' => QualityGrade::GradeA,
                'condition_notes' => 'Mint chassis with zero visible scratches. Battery cycle count under 60 (97% health). Original MagSafe 3 charger included.',
                'warranty_months' => 12,
                'specs' => [
                    'Processor' => 'Apple M2 Pro (10-core CPU, 16-core GPU)',
                    'RAM' => '16GB Unified Memory',
                    'Storage' => '512GB NVMe SSD',
                    'Display' => '14.2" Liquid Retina XDR (120Hz)',
                    'Battery Health' => '97%',
                    'OS' => 'macOS Sequoia',
                ],
                'images' => [],
                'price' => 1299.00,
                'compare_at_price' => 1999.00,
                'stock_quantity' => 8,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['laptops'],
                'title' => 'Lenovo ThinkPad X1 Carbon Gen 10 (i7 / 16GB / 512GB)',
                'slug' => 'lenovo-thinkpad-x1-carbon-gen-10-i7',
                'sku' => 'RNW-TP-X1C10-I7',
                'brand' => 'Lenovo',
                'model_name' => 'ThinkPad X1 Carbon Gen 10',
                'quality_grade' => QualityGrade::Superb,
                'condition_notes' => 'Light keyboard shine, clean matte 14" WUXGA display, fresh Windows 11 Pro installation.',
                'warranty_months' => 12,
                'specs' => [
                    'Processor' => 'Intel Core i7-1260P (12-core)',
                    'RAM' => '16GB LPDDR5',
                    'Storage' => '512GB PCIe Gen 4 SSD',
                    'Display' => '14" 1920x1200 IPS Anti-Glare',
                    'Weight' => '1.12 kg',
                    'OS' => 'Windows 11 Pro',
                ],
                'images' => [],
                'price' => 749.00,
                'compare_at_price' => 1399.00,
                'stock_quantity' => 14,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['laptops'],
                'title' => 'Dell XPS 13 9315 (i5 / 16GB / 256GB)',
                'slug' => 'dell-xps-13-9315-i5-16gb',
                'sku' => 'RNW-DXPS-9315-I5',
                'brand' => 'Dell',
                'model_name' => 'XPS 13 9315',
                'quality_grade' => QualityGrade::Good,
                'condition_notes' => 'Minor cosmetic scuff on bottom cover; screen and keyboard are spotless. Tested 100% functional.',
                'warranty_months' => 6,
                'specs' => [
                    'Processor' => 'Intel Core i5-1230U',
                    'RAM' => '16GB LPDDR4x',
                    'Storage' => '256GB NVMe SSD',
                    'Display' => '13.4" FHD+ InfinityEdge',
                    'OS' => 'Windows 11 Home',
                ],
                'images' => [],
                'price' => 549.00,
                'compare_at_price' => 999.00,
                'stock_quantity' => 5,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['smartphones'],
                'title' => 'Apple iPhone 15 Pro 256GB — Natural Titanium',
                'slug' => 'apple-iphone-15-pro-256gb-natural-titanium',
                'sku' => 'RNW-IP15P-256-NT',
                'brand' => 'Apple',
                'model_name' => 'iPhone 15 Pro',
                'quality_grade' => QualityGrade::GradeA,
                'condition_notes' => 'Unlocked for all carriers. Zero screen scratches, 96% battery health, includes USB-C braided cable.',
                'warranty_months' => 12,
                'specs' => [
                    'Chip' => 'A17 Pro',
                    'Storage' => '256GB',
                    'Display' => '6.1" Super Retina XDR ProMotion',
                    'Battery Health' => '96%',
                    'Connectivity' => '5G / USB-C / Unlocked',
                ],
                'images' => [],
                'price' => 799.00,
                'compare_at_price' => 1099.00,
                'stock_quantity' => 11,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['smartphones'],
                'title' => 'Samsung Galaxy S24 Ultra 256GB — Titanium Gray',
                'slug' => 'samsung-galaxy-s24-ultra-256gb',
                'sku' => 'RNW-SGS24U-256',
                'brand' => 'Samsung',
                'model_name' => 'Galaxy S24 Ultra',
                'quality_grade' => QualityGrade::Superb,
                'condition_notes' => 'Factory unlocked, S-Pen included, minimal micro-wear on frame.',
                'warranty_months' => 12,
                'specs' => [
                    'Chip' => 'Snapdragon 8 Gen 3',
                    'RAM' => '12GB',
                    'Storage' => '256GB',
                    'Display' => '6.8" QHD+ Dynamic AMOLED 2X',
                    'Camera' => '200MP Quad Telephoto',
                ],
                'images' => [],
                'price' => 849.00,
                'compare_at_price' => 1299.00,
                'stock_quantity' => 6,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['monitors'],
                'title' => 'Dell UltraSharp U2723QE 27" 4K USB-C Hub Monitor',
                'slug' => 'dell-ultrasharp-u2723qe-27-4k',
                'sku' => 'RNW-DU2723QE',
                'brand' => 'Dell',
                'model_name' => 'UltraSharp U2723QE',
                'quality_grade' => QualityGrade::GradeA,
                'condition_notes' => 'Zero dead pixels, IPS Black panel calibrated. Includes original stand, power cord, and USB-C cable.',
                'warranty_months' => 12,
                'specs' => [
                    'Resolution' => '3840 x 2160 (4K UHD)',
                    'Panel' => '27" IPS Black (2000:1 contrast)',
                    'Power Delivery' => '90W USB-C Hub',
                    'Ports' => 'HDMI, DisplayPort, RJ45 Ethernet, 5x USB-A',
                ],
                'images' => [],
                'price' => 429.00,
                'compare_at_price' => 649.00,
                'stock_quantity' => 9,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['workstations'],
                'title' => 'Apple Mac Studio M2 Max (32GB / 512GB)',
                'slug' => 'apple-mac-studio-m2-max-32gb',
                'sku' => 'RNW-MSTM2M-32',
                'brand' => 'Apple',
                'model_name' => 'Mac Studio (2023)',
                'quality_grade' => QualityGrade::GradeA,
                'condition_notes' => 'Clean aluminum enclosure, quiet fan profile, stress-tested for 24 hours.',
                'warranty_months' => 12,
                'specs' => [
                    'Processor' => 'Apple M2 Max (12-core CPU, 30-core GPU)',
                    'RAM' => '32GB Unified Memory',
                    'Storage' => '512GB SSD',
                    'Ports' => '4x Thunderbolt 4, 10Gb Ethernet, HDMI',
                ],
                'images' => [],
                'price' => 1499.00,
                'compare_at_price' => 1999.00,
                'stock_quantity' => 3,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['accessories'],
                'title' => 'CalDigit TS4 Thunderbolt 4 Dock (18-Port)',
                'slug' => 'caldigit-ts4-thunderbolt-4-dock',
                'sku' => 'RNW-CD-TS4',
                'brand' => 'CalDigit',
                'model_name' => 'TS4',
                'quality_grade' => QualityGrade::Superb,
                'condition_notes' => 'Includes original 230W power brick and Thunderbolt 4 host cable.',
                'warranty_months' => 12,
                'specs' => [
                    'Host Connection' => 'Thunderbolt 4 (98W Charging)',
                    'Ports' => '18 Ports (2.5GbE, SD/microSD UHS-II, DisplayPort 1.4)',
                    'Compatibility' => 'macOS & Windows',
                ],
                'images' => [],
                'price' => 249.00,
                'compare_at_price' => 399.00,
                'stock_quantity' => 0,
                'is_featured' => false,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['sku' => $product['sku']],
                $product
            );
        }
    }
}
