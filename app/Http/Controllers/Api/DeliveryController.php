<?php

namespace App\Http\Controllers\Api;

use App\Enums\DeliveryType;
use App\Http\Controllers\Controller;
use App\Http\Requests\DeliveryCalculateRequest;
use App\Services\DeliveryCalculatorService;
use Illuminate\Http\JsonResponse;

class DeliveryController extends Controller
{
    public function __construct(
        protected DeliveryCalculatorService $deliveryCalculator,
    ) {}

    public function calculate(DeliveryCalculateRequest $request): JsonResponse
    {
        $result = $this->deliveryCalculator->calculate(
            $request->float('pickup_latitude'),
            $request->float('pickup_longitude'),
            $request->float('return_latitude'),
            $request->float('return_longitude'),
            DeliveryType::from($request->input('delivery_type')),
        );

        if ($result['error']) {
            return response()->json([
                'error' => $result['error'],
                'data' => $result,
            ], 422);
        }

        return response()->json(['data' => $result]);
    }
}
