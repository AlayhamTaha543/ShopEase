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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            // Foreign key for the order this item belongs to
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');

            // Foreign key for the product in this order item
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');

            // Foreign key for the variant of the product (nullable in case there's no variant)
            $table->foreignId('variant_id')->nullable()->constrained('product_variants')->onDelete('cascade');

            // Foreign key for the store from which the product is purchased
            $table->foreignId('store_id')->constrained('stores')->onDelete('cascade');

            // Quantity of the product ordered
            $table->integer('quantity');

            // Price of the product at the time of the order
            $table->decimal('price', 12, 2);

            // Timestamps to track when the order item was created and updated
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('order_items');
    }
};
