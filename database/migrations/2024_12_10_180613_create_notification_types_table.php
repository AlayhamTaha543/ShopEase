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
        Schema::create('notification_types', function (Blueprint $table) {
            $table->id();
            $table->string('type');  // E.g., "Order Update", "Promotion"
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('notification_types');
    }
};
