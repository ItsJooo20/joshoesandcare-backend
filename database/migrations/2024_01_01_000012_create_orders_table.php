<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('delivery_type');

            // Pickup address fields
            $table->string('pickup_address_label')->nullable();
            $table->string('pickup_recipient_name')->nullable();
            $table->string('pickup_recipient_phone')->nullable();
            $table->text('pickup_full_address')->nullable();
            $table->unsignedBigInteger('pickup_province_id')->nullable();
            $table->unsignedBigInteger('pickup_regency_id')->nullable();
            $table->unsignedBigInteger('pickup_district_id')->nullable();
            $table->unsignedBigInteger('pickup_village_id')->nullable();
            $table->string('pickup_postal_code')->nullable();
            $table->decimal('pickup_latitude', 10, 7)->nullable();
            $table->decimal('pickup_longitude', 10, 7)->nullable();
            $table->text('pickup_notes')->nullable();

            // Return address fields
            $table->string('return_address_label')->nullable();
            $table->string('return_recipient_name')->nullable();
            $table->string('return_recipient_phone')->nullable();
            $table->text('return_full_address')->nullable();
            $table->unsignedBigInteger('return_province_id')->nullable();
            $table->unsignedBigInteger('return_regency_id')->nullable();
            $table->unsignedBigInteger('return_district_id')->nullable();
            $table->unsignedBigInteger('return_village_id')->nullable();
            $table->string('return_postal_code')->nullable();
            $table->decimal('return_latitude', 10, 7)->nullable();
            $table->decimal('return_longitude', 10, 7)->nullable();
            $table->text('return_notes')->nullable();

            // Delivery details
            $table->string('return_type')->nullable(); // self_pickup or delivery
            $table->decimal('pickup_distance_km', 8, 2)->nullable();
            $table->decimal('return_distance_km', 8, 2)->nullable();
            $table->decimal('pickup_fee', 12, 2)->default(0);
            $table->decimal('return_fee', 12, 2)->default(0);

            // Totals
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('delivery_fee', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);

            // Promotion
            $table->foreignId('promotion_id')->nullable()->constrained()->nullOnDelete();
            $table->string('promotion_code')->nullable();

            // Status & notes
            $table->string('status')->default('pending_payment');
            $table->text('notes')->nullable();
            $table->text('admin_notes')->nullable();

            // Timestamps
            $table->timestamp('scheduled_pickup_at')->nullable();
            $table->timestamp('picked_up_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
