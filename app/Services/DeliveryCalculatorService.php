<?php

namespace App\Services;

use App\Enums\DeliveryType;
use App\Models\DeliveryZone;
use App\Models\StoreLocation;

class DeliveryCalculatorService
{
    /**
     * Calculate delivery fees based on coordinates and delivery type.
     */
    public function calculate(
        ?float $pickupLat,
        ?float $pickupLng,
        ?float $returnLat,
        ?float $returnLng,
        DeliveryType $deliveryType
    ): array {
        $store = StoreLocation::where('is_active', true)->first();

        if (! $store) {
            return ['error' => 'No active store location found.'];
        }

        $result = [
            'pickup_distance_km' => 0,
            'return_distance_km' => 0,
            'pickup_fee' => 0,
            'return_fee' => 0,
            'total_delivery_fee' => 0,
            'error' => null,
        ];

        // Self drop-off: no delivery fee
        if ($deliveryType === DeliveryType::SelfDropoff) {
            return $result;
        }

        // Calculate pickup distance/fee
        if ($deliveryType->hasPickup() && $pickupLat && $pickupLng) {
            $pickupDistance = $this->calculateDistance(
                $store->latitude,
                $store->longitude,
                $pickupLat,
                $pickupLng
            );

            if ($pickupDistance > (float) $store->max_delivery_distance_km) {
                return [
                    ...$result,
                    'pickup_distance_km' => round($pickupDistance, 2),
                    'error' => "Pickup location is too far ({$pickupDistance} km). Maximum distance is {$store->max_delivery_distance_km} km.",
                ];
            }

            $result['pickup_distance_km'] = round($pickupDistance, 2);
            $result['pickup_fee'] = $this->getFeeByDistance($pickupDistance);
        }

        // Calculate return distance/fee
        if ($deliveryType->hasReturn() && $returnLat && $returnLng) {
            $returnDistance = $this->calculateDistance(
                $store->latitude,
                $store->longitude,
                $returnLat,
                $returnLng
            );

            if ($returnDistance > (float) $store->max_delivery_distance_km) {
                return [
                    ...$result,
                    'return_distance_km' => round($returnDistance, 2),
                    'error' => "Return location is too far ({$returnDistance} km). Maximum distance is {$store->max_delivery_distance_km} km.",
                ];
            }

            $result['return_distance_km'] = round($returnDistance, 2);
            $result['return_fee'] = $this->getFeeByDistance($returnDistance);
        }

        $result['total_delivery_fee'] = $result['pickup_fee'] + $result['return_fee'];

        return $result;
    }

    /**
     * Calculate distance between two coordinates using the Haversine formula.
     */
    public function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371; // km

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earthRadius * $c, 2);
    }

    /**
     * Get delivery fee based on distance from delivery zones.
     */
    public function getFeeByDistance(float $distanceKm): float
    {
        $zone = DeliveryZone::where('is_active', true)
            ->where('min_distance_km', '<=', $distanceKm)
            ->where('max_distance_km', '>=', $distanceKm)
            ->first();

        return $zone ? (float) $zone->fee : 0;
    }
}
