<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMealsTable extends Migration
{
    public function up()
    {
        Schema::create('meals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('donation_id');
            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('quantity');
            $table->date('available_date');
            $table->time('from_time');
            $table->time('to_time');
            $table->string('image_path')->nullable();
            $table->timestamps();

            $table->foreign('donation_id')->references('id')->on('donations')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('meals');
    }
}
