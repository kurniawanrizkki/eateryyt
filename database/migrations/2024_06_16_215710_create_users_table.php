<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('password');
            $table->string('name');
            $table->string('nomor_telp');
            $table->enum('user_type', ['Mahasiswa', 'Donatur', 'Admin']);
            $table->string('nim_nip')->nullable();
            $table->string('foto_ktp_ktm')->nullable();
            $table->string('swafoto')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
}
