<?php

namespace App\Http\Requests;

use App\Enums\DeliveryType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'delivery_type' => ['required', Rule::enum(DeliveryType::class)],

            // Items
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.notes' => ['nullable', 'string', 'max:500'],

            // Pickup address
            'pickup_address_label' => ['nullable', 'string', 'max:100'],
            'pickup_recipient_name' => ['nullable', 'string', 'max:255'],
            'pickup_recipient_phone' => ['nullable', 'string', 'max:20'],
            'pickup_full_address' => ['nullable', 'string', 'max:1000'],
            'pickup_province_id' => ['nullable', 'integer', 'exists:provinces,id'],
            'pickup_regency_id' => ['nullable', 'integer', 'exists:regencies,id'],
            'pickup_district_id' => ['nullable', 'integer', 'exists:districts,id'],
            'pickup_village_id' => ['nullable', 'integer', 'exists:villages,id'],
            'pickup_postal_code' => ['nullable', 'string', 'max:10'],
            'pickup_latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'pickup_longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'pickup_notes' => ['nullable', 'string', 'max:500'],

            // Return address
            'return_address_label' => ['nullable', 'string', 'max:100'],
            'return_recipient_name' => ['nullable', 'string', 'max:255'],
            'return_recipient_phone' => ['nullable', 'string', 'max:20'],
            'return_full_address' => ['nullable', 'string', 'max:1000'],
            'return_province_id' => ['nullable', 'integer', 'exists:provinces,id'],
            'return_regency_id' => ['nullable', 'integer', 'exists:regencies,id'],
            'return_district_id' => ['nullable', 'integer', 'exists:districts,id'],
            'return_village_id' => ['nullable', 'integer', 'exists:villages,id'],
            'return_postal_code' => ['nullable', 'string', 'max:10'],
            'return_latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'return_longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'return_notes' => ['nullable', 'string', 'max:500'],

            // Extra
            'promotion_code' => ['nullable', 'string'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'scheduled_pickup_at' => ['nullable', 'date', 'after:now'],
        ];
    }
}
