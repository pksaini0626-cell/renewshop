<?php

namespace App\Filament\Widgets;

use App\Enums\InquiryStatus;
use App\Models\Inquiry;
use App\Models\Order;
use App\Models\Product;
use App\Models\Vendor;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RenewShopOverviewStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $heading = 'Storefront & Sourcing Overview';

    protected function getStats(): array
    {
        $activeProducts = Product::query()->active()->count();
        $inStockProducts = Product::query()->available()->count();
        $outOfStockProducts = Product::query()->active()->where('stock_quantity', '<=', 0)->count();

        $activeVendors = Vendor::query()->active()->count();
        $totalVendors = Vendor::query()->count();

        $newInquiries = Inquiry::query()->where('status', InquiryStatus::New->value)->count();
        $openInquiries = Inquiry::query()->open()->count();

        $paidOrdersQuery = Order::query()->prepaid()->paid();
        $paidOrdersCount = (clone $paidOrdersQuery)->count();
        $paidRevenue = (float) (clone $paidOrdersQuery)->sum('total_amount');

        return [
            Stat::make('Active Products', number_format($activeProducts))
                ->description("{$inStockProducts} in stock · {$outOfStockProducts} out of stock")
                ->descriptionIcon(Heroicon::OutlinedDevicePhoneMobile)
                ->color($outOfStockProducts > 0 ? 'warning' : 'success'),

            Stat::make('Active B2B Vendors', number_format($activeVendors))
                ->description("{$totalVendors} total registered partners")
                ->descriptionIcon(Heroicon::OutlinedBuildingOffice2)
                ->color('primary'),

            Stat::make('New Inquiries / Leads', number_format($newInquiries))
                ->description("{$openInquiries} open leads awaiting conversion")
                ->descriptionIcon(Heroicon::OutlinedChatBubbleLeftRight)
                ->color($newInquiries > 0 ? 'info' : 'gray'),

            Stat::make('Verified Prepaid Sales', '₹'.number_format($paidRevenue, 0))
                ->description("{$paidOrdersCount} paid 100% prepaid orders")
                ->descriptionIcon(Heroicon::OutlinedBanknotes)
                ->color('success'),
        ];
    }
}
