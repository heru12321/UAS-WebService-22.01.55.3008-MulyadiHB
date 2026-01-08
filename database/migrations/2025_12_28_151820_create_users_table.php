<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('username');
            $table->string('password');
            $table->string('alamat')->nullable();
            $table->string('api_token')->nullable();
            $table->timestamps();
        });

        Schema::create('kategoris', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id');
            $table->string('nama');
            $table->timestamps();
        });

         Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id');
            $table->decimal('pengeluaran_hari', 15, 2)->nullable();
            $table->decimal('pengeluaran_bulan', 15, 2)->nullable();
            $table->timestamps();
        });

         Schema::create('dompets', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id');
            $table->string('nama');
            $table->timestamps();
        });

         Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id');
            $table->bigInteger('dompet_id');
            $table->bigInteger('kategori_id');
            $table->date('tanggal');
            $table->string('tipe');
            $table->decimal('nominal', 15, 2);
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
        Schema::dropIfExists('users');
        Schema::dropIfExists('kategoris');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('dompets');
        Schema::dropIfExists('transaksis');
    }
}
