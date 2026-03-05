<?php

namespace App\Services;

use App\Enums\DeliveryType;
use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(
        protected DeliveryCalculatorService $deliveryCalculator,
        protected PromotionService $promotionService,
    ) {}

    /**
     * Create a new order.
     */
    public function createOrder(array $data): Order
    {
        return DB::transaction(function () use ($data) {
            $deliveryType = DeliveryType::from($data['delivery_type']);

            // Calculate delivery
            $deliveryResult = $this->deliveryCalculator->calculate(
                $data['pickup_latitude'] ?? null,
                $data['pickup_longitude'] ?? null,
                $data['return_latitude'] ?? null,
                $data['return_longitude'] ?? null,
                $deliveryType,
            );

            if ($deliveryResult['error']) {
                throw new \Exception($deliveryResult['error']);
            }

            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'user_id' => Auth::id(),
                'delivery_type' => $deliveryType,
                'status' => OrderStatus::PendingPayment,

                // Pickup address
                'pickup_address_label' => $data['pickup_address_label'] ?? null,
                'pickup_recipient_name' => $data['pickup_recipient_name'] ?? null,
                'pickup_recipient_phone' => $data['pickup_recipient_phone'] ?? null,
                'pickup_full_address' => $data['pickup_full_address'] ?? null,
                'pickup_province_id' => $data['pickup_province_id'] ?? null,
                'pickup_regency_id' => $data['pickup_regency_id'] ?? null,
                'pickup_district_id' => $data['pickup_district_id'] ?? null,
                'pickup_village_id' => $data['pickup_village_id'] ?? null,
                'pickup_postal_code' => $data['pickup_postal_code'] ?? null,
                'pickup_latitude' => $data['pickup_latitude'] ?? null,
                'pickup_longitude' => $data['pickup_longitude'] ?? null,
                'pickup_notes' => $data['pickup_notes'] ?? null,

                // Return address
                'return_address_label' => $data['return_address_label'] ?? null,
                'return_recipient_name' => $data['return_recipient_name'] ?? null,
                'return_recipient_phone' => $data['return_recipient_phone'] ?? null,
                'return_full_address' => $data['return_full_address'] ?? null,
                'return_province_id' => $data['return_province_id'] ?? null,
                'return_regency_id' => $data['return_regency_id'] ?? null,
                'return_district_id' => $data['return_district_id'] ?? null,
                'return_village_id' => $data['return_village_id'] ?? null,
                'return_postal_code' => $data['return_postal_code'] ?? null,
                'return_latitude' => $data['return_latitude'] ?? null,
                'return_longitude' => $data['return_longitude'] ?? null,
                'return_notes' => $data['return_notes'] ?? null,

                // Delivery calculations
                'pickup_distance_km' => $deliveryResult['pickup_distance_km'],
                'return_distance_km' => $deliveryResult['return_distance_km'],
                'pickup_fee' => $deliveryResult['pickup_fee'],
                'return_fee' => $deliveryResult['return_fee'],
                'delivery_fee' => $deliveryResult['total_delivery_fee'],

                'notes' => $data['notes'] ?? null,
            ]);

            // Create order items
            $subtotal = 0;
            foreach ($data['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                $price = $product->current_price;
                $quantity = $item['quantity'] ?? 1;
                $itemSubtotal = $price * $quantity;

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_type' => $product->type->value,
                    'product_name' => $product->name,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $itemSubtotal,
                    'notes' => $item['notes'] ?? null,
                ]);

                $subtotal += $itemSubtotal;
            }

            $order->subtotal = $subtotal;
            $order->total_amount = $subtotal + $deliveryResult['total_delivery_fee'];

            // Apply promotion if provided
            if (! empty($data['promotion_code'])) {
                $promoResult = $this->promotionService->applyPromotion($order, $data['promotion_code']);
                if ($promoResult['valid']) {
                    $order->promotion_id = $promoResult['promotion_id'];
                    $order->promotion_code = $data['promotion_code'];
                    $order->discount_amount = $promoResult['discount_amount'];
                    $order->total_amount -= $promoResult['discount_amount'];
                    $this->promotionService->incrementUsage($promoResult['promotion_id']);
                }
            }

            $order->save();

            // Create transaction history
            $this->createTransactionHistory(
                $order->id,
                'order_created',
                "Order {$order->order_number} created with total Rp " . number_format($order->total_amount, 0, ',', '.')
            );

            return $order->load('items');
        });
    }

    /**
     * Generate unique order number: JSC-YYYYMMDD-XXXX
     */
    public function generateOrderNumber(): string
    {
        $date = now()->format('Ymd');
        $prefix = "JSC-{$date}-";

        $lastOrder = Order::withTrashed()
            ->where('order_number', 'like', "{$prefix}%")
            ->orderByDesc('order_number')
            ->first();

        if ($lastOrder) {
            $lastNumber = (int) substr($lastOrder->order_number, -4);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Calculate order totals.
     */
    public function calculateTotals(Order $order): Order
    {
        $subtotal = $order->items->sum('subtotal');
        $deliveryFee = (float) $order->pickup_fee + (float) $order->return_fee;

        $order->subtotal = $subtotal;
        $order->delivery_fee = $deliveryFee;
        $order->total_amount = $subtotal + $deliveryFee - (float) $order->discount_amount;
        $order->save();

        return $order;
    }

    /**
     * Create transaction history entry.
     */
    public function createTransactionHistory(int $orderId, string $type, string $description, float $amount = 0): Transaction
    {
        $order = Order::find($orderId);

        return Transaction::create([
            'user_id' => $order?->user_id,
            'order_id' => $orderId,
            'type' => $type,
            'description' => $description,
            'amount' => $amount ?: ($order?->total_amount ?? 0),
            'created_by' => Auth::id(),
        ]);
    }
}
