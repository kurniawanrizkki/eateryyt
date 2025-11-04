<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDonationsReasonsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('donation_reasons', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('donation_id');
            $table->enum('reason', ['hanya ingin berbagi/personal', 'sponsor/iklan']);
            $table->text('reason_description')->nullable();
            $table->string('sponsor_name')->nullable();
            $table->text('sponsor_description')->nullable();
            $table->timestamps();

            $table->foreign('donation_id')->references('id')->on('donations')->onDelete('cascade');
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('donations_reasons');
    }
}
