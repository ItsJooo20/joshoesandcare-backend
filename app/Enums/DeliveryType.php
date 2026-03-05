<?php

namespace App\Enums;

enum DeliveryType: string
{
    case SelfDropoff = 'self_dropoff';
    case PickupOnly = 'pickup_only';
    case PickupAndReturn = 'pickup_and_return';
    case FullDelivery = 'full_delivery';

    public function label(): string
    {
        return match ($this) {
            self::SelfDropoff => 'Self Drop-off (No Fee)',
            self::PickupOnly => 'Pickup Only',
            self::PickupAndReturn => 'Pickup & Return',
            self::FullDelivery => 'Full Delivery',
        };
    }

    public function hasPickup(): bool
    {
        return match ($this) {
            self::SelfDropoff => false,
            self::PickupOnly, self::PickupAndReturn, self::FullDelivery => true,
        };
    }

    public function hasReturn(): bool
    {
        return match ($this) {
            self::SelfDropoff, self::PickupOnly => false,
            self::PickupAndReturn, self::FullDelivery => true,
        };
    }
}
