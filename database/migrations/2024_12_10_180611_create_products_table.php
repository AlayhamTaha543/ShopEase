<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            // $table->text('description');
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            // $table->decimal('price', 12, 2);
            // $table->integer('quantity')->unsigned();
            // $table->string('image')->default('default_product.png');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('products');
    }
}
