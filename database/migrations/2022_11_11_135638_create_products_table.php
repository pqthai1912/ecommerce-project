<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('title');
            $table->unsignedBigInteger('category_id');
//            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->unsignedBigInteger('seller_id'); //ai bán
//            $table->foreignId('brand_id')->constrained('brands')->onDelete('cascade'); // nhập tay chuỗi
            $table->string('brand');
            $table->longText('description')->nullable();

            $table->bigInteger('original_price');
            $table->bigInteger('selling_price');
            $table->integer('qty');//so luong
            $table->json('attributes')->nullable();

            $table->tinyInteger('status');
            $table->tinyInteger('trending');
//            $table->mediumText('meta_title');
//            $table->mediumText('meta_keywords');
            $table->string('other_attribute')->nullable();
            $table->integer('average_star')->default('0');
            // rate, đã bán dc bn

            // seller
            $table->timestamps();

            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->foreign('seller_id')->references('id')->on('sellers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
};
