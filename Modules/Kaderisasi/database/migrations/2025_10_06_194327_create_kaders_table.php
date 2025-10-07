<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  /**
   * Run the migrations.
   */
  public function up() : void
  {
    Schema::create('kaders', function (Blueprint $table) {
      $table->id();
      $table->uuid('uuid')->unique()->index();

      $table->string('fullname');
      $table->unsignedBigInteger('komisariat_id')->nullable();
      $table->unsignedBigInteger('rayon_id')->nullable();
      $table->unsignedBigInteger('user_id')->nullable();
      $table->unsignedBigInteger('level_kaderisasi_id')->nullable();

      $table->string('nim_nik')->nullable();
      $table->string('jk')->nullable();
      $table->string('tempat_lahir')->nullable();
      $table->date('tgl_lahir')->nullable();
      $table->text('alamat')->nullable();
      $table->text('alamat_domisili')->nullable();
      $table->string('sma')->nullable();
      $table->string('thn_lulus_sma')->nullable();
      $table->string('thn_masuk')->nullable();
      $table->string('prodi')->nullable();
      $table->string('no_telp')->nullable();
      $table->string('thn_mapaba')->nullable();
      $table->string('thn_pkd')->nullable();
      $table->string('thn_pkl')->nullable();
      $table->string('thn_pkn')->nullable();

      $table->string('created_by')->default('unknown');
      $table->string('updated_by')->default('unknown');
      $table->string('deleted_by')->nullable();
      $table->softDeletes();
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down() : void
  {
    Schema::dropIfExists('kaders');
  }
};
