<?php

namespace App\Enums;

enum PromotionType: string
{
    case FreeDelivery = 'free_delivery';
    case PercentageDiscount = 'percentage_discount';
    case FixedDiscount = 'fixed_discount';
    case DeliveryDiscountPercentage = 'delivery_discount_percentage';
    case DeliveryDiscountFixed = 'delivery_discount_fixed';

    public function label(): string
    {
        return match ($this) {
            self::FreeDelivery => 'Free Delivery',
            self::PercentageDiscount => 'Percentage Discount',
            self::FixedDiscount => 'Fixed Discount',
            self::DeliveryDiscountPercentage => 'Delivery Discount (%)',
            self::DeliveryDiscountFixed => 'Delivery Discount (Fixed)',
        };
    }
}
