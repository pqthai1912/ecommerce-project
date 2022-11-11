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
        Schema::create('sellers', function (Blueprint $table) {
            $table->increments('id');
            $table->bigInteger('user_id'); // thuộc tài khoản user nào
            $table->bigInteger('category_id'); // bán thể loại gì
            $table->string('name'); // tên trên cccd
            $table->string('identity_card'); // số định danh trên cccd
            $table->string('store_name');
            $table->string('logo')->nullable(); // hiển thị trên cửa hàng
            $table->string('address'); //nơi bán hàng
            $table->string('phone');
            //cần 1 cột id_ví, nữa bổ sung sau
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sellers');
    }
};
