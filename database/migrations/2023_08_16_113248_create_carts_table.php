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
        Schema::create('carts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('pro_id');
            $table->unsignedBigInteger('brand_id');
            $table->string('pro_image')->nullable();
            $table->string('pro_name')->nullable();
            $table->string('pro_price')->nullable();
            $table->string('attr_updated_price')->nullable();
            $table->string('unit_price')->nullable();
            $table->string('pro_quantity')->nullable();
            $table->string('pro_color')->nullable();
            $table->string('pro_size')->nullable();
            $table->longText('pro_description')->nullable();
            $table->string('user_email');
            $table->string('session_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
