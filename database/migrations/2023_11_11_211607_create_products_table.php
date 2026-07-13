<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('category_id');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->unsignedInteger('sub_category_id');
            $table->foreign('sub_category_id')->references('id')->on('sub_categories')->onDelete('cascade');
            $table->unsignedInteger('uid');
            $table->foreign('uid')->references('id')->on('users')->onDelete('cascade');
            $table->string('highresval')->nullable();
            $table->string('compatiblebrowsers')->nullable();
            $table->string('compatiblewith')->nullable();
            $table->string('extensions')->nullable();
            $table->string('url')->nullable();
            $table->string('inputtags')->nullable();
            $table->string('productname')->nullable();
            $table->string('description')->nullable();
            $table->string('images')->nullable();
            $table->string('regular_price')->nullable();
            $table->string('extended_price')->nullable();
            $table->string('slug')->nullable();
            $table->string('featured')->default('0');
            $table->string('status')->default('0');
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
        Schema::dropIfExists('products');
    }
}
