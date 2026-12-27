<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePropertyProduct extends Migration
{
    /** связывает товары (products) со свойствами (properties), чтобы задать,
     * какие вообще характеристики применимы к товару (например, для телефона — «память») */
    public function up()
    {
        Schema::create('property_product', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('product_id');
            $table->unsignedInteger('property_id');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('property_product');
    }
}
