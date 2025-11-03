<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('store_product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_product_id')->constrained('store_product')->onDelete('cascade');
            $table->foreignId('product_variant_id')->constrained('product_variants')->onDelete('cascade');
            $table->decimal('variant_price', 12, 2)->nullable(); // Optional: store-specific variant price
            $table->integer('variant_quantity')->nullable(); // Optional: store-specific variant quantity
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('store_product_variants');
    }
};
