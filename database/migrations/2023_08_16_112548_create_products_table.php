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
        Schema::create('products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('category_id')->unsigned();
            $table->bigInteger('subcategory_id')->unsigned();
            $table->bigInteger('childcategory_id')->nullable();
            $table->bigInteger('brand_id')->unsigned();
            $table->string('front_image');
            $table->string('back_image');
            $table->string('name');
            $table->string('slug');
            $table->string('current_price')->nullable();
            $table->string('previous_price')->nullable();
            $table->string('stock')->nullable();
            $table->string('highlights')->nullable();
            $table->string('product_tags')->nullable();
            $table->string('sku');
            $table->longText('short_description')->nullable();
            $table->longText('long_description')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->longText('meta_description')->nullable();
            $table->integer('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
