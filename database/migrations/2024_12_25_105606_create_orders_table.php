<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Foreign key for the user placing the order
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // Foreign key for the store from where the order was placed
            $table->foreignId('store_id')->nullable()->constrained('stores')->onDelete('cascade');

            // Foreign key for the driver delivering the order (nullable for unassigned)
            $table->foreignId('driver_id')->nullable()->constrained('drivers')->onDelete('set null');

            // Total price of the order
            $table->decimal('total_price', 12, 2);

            // Order status
            $table->enum('status', ['pending', 'confirmed', 'canceled', 'delivered'])->default('pending');

            // Payment method
            $table->enum('payment_method', ['Credit Card', 'Cash on Delivery', 'Paypal'])->default('cash_on_delivery');

            // Timestamps to track when the order was created and updated
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
};
