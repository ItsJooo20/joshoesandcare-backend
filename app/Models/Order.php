<?php

namespace App\Models;

use App\Enums\DeliveryType;
use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_number',
        'user_id',
        'delivery_type',

        // Pickup address
        'pickup_address_label',
        'pickup_recipient_name',
        'pickup_recipient_phone',
        'pickup_full_address',
        'pickup_province_id',
        'pickup_regency_id',
        'pickup_district_id',
        'pickup_village_id',
        'pickup_postal_code',
        'pickup_latitude',
        'pickup_longitude',
        'pickup_notes',

        // Return address
        'return_address_label',
        'return_recipient_name',
        'return_recipient_phone',
        'return_full_address',
        'return_province_id',
        'return_regency_id',
        'return_district_id',
        'return_village_id',
        'return_postal_code',
        'return_latitude',
        'return_longitude',
        'return_notes',

        // Delivery
        'return_type',
        'pickup_distance_km',
        'return_distance_km',
        'pickup_fee',
        'return_fee',

        // Totals
        'subtotal',
        'delivery_fee',
        'discount_amount',
        'total_amount',

        // Promotion
        'promotion_id',
        'promotion_code',

        // Status
        'status',
        'notes',
        'admin_notes',

        // Timestamps
        'scheduled_pickup_at',
        'picked_up_at',
        'completed_at',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'delivery_type' => DeliveryType::class,
            'status' => OrderStatus::class,
            'pickup_latitude' => 'decimal:7',
            'pickup_longitude' => 'decimal:7',
            'return_latitude' => 'decimal:7',
            'return_longitude' => 'decimal:7',
            'pickup_distance_km' => 'decimal:2',
            'return_distance_km' => 'decimal:2',
            'pickup_fee' => 'decimal:2',
            'return_fee' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'delivery_fee' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'scheduled_pickup_at' => 'datetime',
            'picked_up_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function latestPayment()
    {
        return $this->hasOne(Payment::class)->latest();
    }
}
