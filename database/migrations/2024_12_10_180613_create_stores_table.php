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
        Schema::create('stores', function (Blueprint $table) {
            $table->id(); // Store ID
            $table->string('name'); // Store name
            $table->unsignedBigInteger('store_admin_id'); // Foreign key for the store owner
            $table->string('image')->default('default_store.png')->nullable();
            $table->text('description')->nullable(); // Store description
            $table->timestamps();

            // Foreign key to link the store to the store owner
            $table->foreign('store_admin_id')->references('id')->on('store_admins')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('stores');
    }
};
