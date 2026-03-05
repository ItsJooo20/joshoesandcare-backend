<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PromotionValidateRequest;
use App\Models\Order;
use App\Models\Product;
use App\Services\PromotionService;
use Illuminate\Http\JsonResponse;

class PromotionController extends Controller
{
    public function __construct(
        protected PromotionService $promotionService,
    ) {}

    public function validate(PromotionValidateRequest $request): JsonResponse
    {
        // Build a temporary order object for validation
        $order = new Order;
        $order->subtotal = $request->input('subtotal', 0);
        $order->delivery_fee = 0;
        $order->pickup_distance_km = $request->input('delivery_distance_km', 0);
        $order->return_distance_km = $request->input('delivery_distance_km', 0);

        // Calculate subtotal from items if not provided
        if (! $request->filled('subtotal')) {
            $subtotal = 0;
            foreach ($request->input('items', []) as $item) {
                $product = Product::find($item['product_id']);
                if ($product) {
                    $subtotal += $product->current_price * ($item['quantity'] ?? 1);
                }
            }
            $order->subtotal = $subtotal;
        }

        // Build temporary items relation for condition checking
        $orderItems = collect();
        foreach ($request->input('items', []) as $item) {
            $product = Product::with('category')->find($item['product_id']);
            if ($product) {
                $orderItems->push((object) [
                    'product_id' => $product->id,
                    'product' => $product,
                    'quantity' => $item['quantity'] ?? 1,
                ]);
            }
        }
        $order->setRelation('items', $orderItems);

        $result = $this->promotionService->applyPromotion($order, $request->input('code'));

        return response()->json($result, $result['valid'] ? 200 : 422);
    }
}
