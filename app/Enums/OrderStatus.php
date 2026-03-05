<?php

namespace App\Enums;

enum OrderStatus: string
{
    case PendingPayment = 'pending_payment';
    case Paid = 'paid';
    case PickupScheduled = 'pickup_scheduled';
    case InProgress = 'in_progress';
    case ReadyForPickup = 'ready_for_pickup';
    case OutForDelivery = 'out_for_delivery';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::PendingPayment => 'Pending Payment',
            self::Paid => 'Paid',
            self::PickupScheduled => 'Pickup Scheduled',
            self::InProgress => 'In Progress',
            self::ReadyForPickup => 'Ready for Pickup',
            self::OutForDelivery => 'Out for Delivery',
            self::Completed => 'Completed',
            self::Cancelled => 'Cancelled',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PendingPayment => 'warning',
            self::Paid => 'info',
            self::PickupScheduled => 'info',
            self::InProgress => 'primary',
            self::ReadyForPickup => 'success',
            self::OutForDelivery => 'info',
            self::Completed => 'success',
            self::Cancelled => 'danger',
        };
    }
}
