<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('brand_id');
            $table->unsignedBigInteger('pro_id');
            $table->string('user_email');
            $table->string('pro_name');
            $table->string('pro_color')->nullable();
            $table->string('pro_price');
            $table->string('pro_unit_price');
            $table->string('attr_updated_price');
            $table->string('pro_size')->nullable();
            $table->string('pro_quantity');
            $table->string('pro_image');
            $table->longText('pro_description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_products');
    }
};
