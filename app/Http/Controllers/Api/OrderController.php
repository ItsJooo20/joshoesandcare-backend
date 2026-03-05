<?php

namespace App\Http\Controllers\Api;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\CreateOrderRequest;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService,
    ) {}

    public function store(CreateOrderRequest $request): JsonResponse
    {
        try {
            $order = $this->orderService->createOrder($request->validated());

            return response()->json([
                'message' => 'Order created successfully.',
                'data' => $order->load(['items', 'user']),
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function index(Request $request): JsonResponse
    {
        $orders = $request->user()
            ->orders()
            ->with(['items', 'latestPayment'])
            ->latest()
            ->paginate(15);

        return response()->json($orders);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $order = $request->user()
            ->orders()
            ->with(['items', 'payments', 'promotion'])
            ->findOrFail($id);

        return response()->json(['data' => $order]);
    }

    public function cancel(Request $request, int $id): JsonResponse
    {
        $order = $request->user()
            ->orders()
            ->findOrFail($id);

        if (! in_array($order->status, [OrderStatus::PendingPayment, OrderStatus::Paid])) {
            return response()->json([
                'message' => 'Order cannot be cancelled at this stage.',
            ], 422);
        }

        $order->update([
            'status' => OrderStatus::Cancelled,
            'cancelled_at' => now(),
        ]);

        $this->orderService->createTransactionHistory(
            $order->id,
            'order_cancelled',
            "Order {$order->order_number} cancelled by customer."
        );

        return response()->json([
            'message' => 'Order cancelled successfully.',
            'data' => $order->fresh(),
        ]);
    }

    public function history(Request $request): JsonResponse
    {
        $orders = $request->user()
            ->orders()
            ->with(['items'])
            ->whereIn('status', [OrderStatus::Completed, OrderStatus::Cancelled])
            ->latest()
            ->paginate(15);

        return response()->json($orders);
    }
}
