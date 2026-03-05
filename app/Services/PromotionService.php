<?php

namespace App\Services;

use App\Enums\PromotionType;
use App\Models\Order;
use App\Models\Promotion;

class PromotionService
{
    /**
     * Apply a promotion code to an order.
     */
    public function applyPromotion(Order $order, string $code): array
    {
        $promotion = Promotion::where('code', $code)->first();

        if (! $promotion) {
            return ['valid' => false, 'message' => 'Promotion code not found.'];
        }

        if (! $promotion->isValid()) {
            return ['valid' => false, 'message' => 'Promotion code is expired or no longer available.'];
        }

        $conditions = $promotion->conditions ?? [];
        if (! $this->validateConditions($order, $conditions)) {
            return ['valid' => false, 'message' => 'Order does not meet promotion conditions.'];
        }

        $discount = $this->calculateDiscount($order, $promotion);

        return [
            'valid' => true,
            'promotion_id' => $promotion->id,
            'discount_amount' => $discount,
            'message' => "Promotion '{$promotion->name}' applied successfully.",
        ];
    }

    /**
     * Validate promotion conditions against an order.
     */
    public function validateConditions(Order $order, array $conditions): bool
    {
        // Check minimum items
        if (isset($conditions['min_items'])) {
            $totalItems = $order->items->sum('quantity');
            if ($totalItems < $conditions['min_items']) {
                return false;
            }
        }

        // Check maximum distance
        if (isset($conditions['max_distance_km'])) {
            $maxOrderDistance = max(
                (float) ($order->pickup_distance_km ?? 0),
                (float) ($order->return_distance_km ?? 0)
            );
            if ($maxOrderDistance > $conditions['max_distance_km']) {
                return false;
            }
        }

        // Check minimum purchase
        if (isset($conditions['min_purchase'])) {
            if ((float) $order->subtotal < $conditions['min_purchase']) {
                return false;
            }
        }

        // Check applicable categories
        if (isset($conditions['applicable_categories'])) {
            $orderCategoryIds = $order->items->pluck('product.category_id')->unique()->toArray();
            $hasApplicable = ! empty(array_intersect($orderCategoryIds, $conditions['applicable_categories']));
            if (! $hasApplicable) {
                return false;
            }
        }

        return true;
    }

    /**
     * Calculate the discount amount based on promotion type.
     */
    public function calculateDiscount(Order $order, Promotion $promotion): float
    {
        return match ($promotion->type) {
            PromotionType::FreeDelivery => (float) $order->delivery_fee,

            PromotionType::PercentageDiscount => round(
                (float) $order->subtotal * ((float) $promotion->value / 100), 2
            ),

            PromotionType::FixedDiscount => min((float) $promotion->value, (float) $order->subtotal),

            PromotionType::DeliveryDiscountPercentage => round(
                (float) $order->delivery_fee * ((float) $promotion->value / 100), 2
            ),

            PromotionType::DeliveryDiscountFixed => min(
                (float) $promotion->value, (float) $order->delivery_fee
            ),

            default => 0,
        };
    }

    /**
     * Increment usage count for a promotion.
     */
    public function incrementUsage(int $promotionId): void
    {
        Promotion::where('id', $promotionId)->increment('used_count');
    }
}
