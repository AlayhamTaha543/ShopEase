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
        Schema::create('shopping_carts', function (Blueprint $table) {
            $table->id();

            // Foreign key for the user who owns the shopping cart
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // Foreign key for the product added to the shopping cart
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');

            // Foreign key for the store-specific product (pivot between product and store)
            $table->foreignId('store_product_id')->nullable()->constrained('store_product')->onDelete('cascade');

            // Foreign key for the variant of the product
            $table->foreignId('variant_id')->nullable()->constrained('product_variants')->onDelete('cascade');

            // Foreign key for the store where the product was added
            $table->foreignId('store_id')->nullable()->constrained('stores')->onDelete('cascade');

            // Quantity of the product in the cart
            $table->integer('quantity');
            $table->decimal('price', 12, 2);


            // Timestamps for tracking when the item was added to the cart
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('shopping_carts');
    }
};
