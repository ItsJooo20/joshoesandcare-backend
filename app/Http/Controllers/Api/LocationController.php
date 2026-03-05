<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\Province;
use App\Models\Regency;
use App\Models\Village;
use Illuminate\Http\JsonResponse;

class LocationController extends Controller
{
    public function provinces(): JsonResponse
    {
        return response()->json(['data' => Province::orderBy('name')->get()]);
    }

    public function regencies(string $provinceCode): JsonResponse
    {
        $regencies = Regency::where('province_code', $provinceCode)->orderBy('regency')->get();

        return response()->json(['data' => $regencies]);
    }

    public function districts(string $regencyCode): JsonResponse
    {
        $districts = District::where('regency_full_code', $regencyCode)->orderBy('district')->get();

        return response()->json(['data' => $districts]);
    }

    public function villages(string $districtFullCode): JsonResponse
    {
        $villages = Village::where('district_full_code', $districtFullCode)->orderBy('village')->get();

        return response()->json(['data' => $villages]);
    }
}
