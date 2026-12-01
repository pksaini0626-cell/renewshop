<?php

namespace App\Enums;

use App\Enums\Concerns\HasEnumOptions;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ProcurementStatus: string implements HasColor, HasLabel
{
    use HasEnumOptions;

    case PendingProcurement = 'pending_procurement';
    case SourcingFromVendor = 'sourcing_from_vendor';
    case ReceivedAtHub = 'received_at_hub';
    case ReadyToShip = 'ready_to_ship';

    public function getLabel(): string
    {
        return match ($this) {
            self::PendingProcurement => 'Pending Procurement',
            self::SourcingFromVendor => 'Sourcing from Vendor',
            self::ReceivedAtHub => 'Received at Delhi Hub',
            self::ReadyToShip => 'Ready to Ship',
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::PendingProcurement => 'gray',
            self::SourcingFromVendor => 'warning',
            self::ReceivedAtHub => 'info',
            self::ReadyToShip => 'success',
        };
    }
}
