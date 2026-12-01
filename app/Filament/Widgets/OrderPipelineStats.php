<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OrderPipelineStats extends StatsOverviewWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Prepaid, Procurement & Delhi Dispatch Pipeline';

    protected function getStats(): array
    {
        $awaitingPayment = Order::query()
            ->prepaid()
            ->where('payment_status', PaymentStatus::Pending->value)
            ->whereNotIn('order_status', [OrderStatus::Cancelled->value, OrderStatus::Returned->value])
            ->count();

        $inProcurement = Order::query()
            ->awaitingProcurement()
            ->whereNotIn('order_status', [OrderStatus::Cancelled->value, OrderStatus::Returned->value])
            ->count();

        $readyForDispatch = Order::query()
            ->readyForDispatch()
            ->count();

        $shippedCount = Order::query()->where('order_status', OrderStatus::Shipped->value)->count();
        $deliveredCount = Order::query()->where('order_status', OrderStatus::Delivered->value)->count();

        return [
            Stat::make('Awaiting Prepaid Verification', number_format($awaitingPayment))
                ->description('UPI / bank transfer confirmation pending')
                ->descriptionIcon(Heroicon::OutlinedClock)
                ->color($awaitingPayment > 0 ? 'warning' : 'gray'),

            Stat::make('In B2B Procurement', number_format($inProcurement))
                ->description('Paid orders sourcing from B2B partners')
                ->descriptionIcon(Heroicon::OutlinedCube)
                ->color($inProcurement > 0 ? 'info' : 'gray'),

            Stat::make('Ready for Delhi Dispatch', number_format($readyForDispatch))
                ->description('Prepaid verified & QC passed at hub')
                ->descriptionIcon(Heroicon::OutlinedTruck)
                ->color($readyForDispatch > 0 ? 'success' : 'gray'),

            Stat::make('Shipped & Delivered', number_format($shippedCount + $deliveredCount))
                ->description("{$shippedCount} in transit · {$deliveredCount} delivered")
                ->descriptionIcon(Heroicon::OutlinedCheckCircle)
                ->color('success'),
        ];
    }
}
