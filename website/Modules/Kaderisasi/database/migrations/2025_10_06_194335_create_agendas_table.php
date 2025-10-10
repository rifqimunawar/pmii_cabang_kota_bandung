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
    Schema::create('agendas', function (Blueprint $table) {
      $table->id();
      $table->uuid('uuid')->unique()->index();

      $table->string('title');
      $table->string('cabang')->default('PMII Cabang Kota Bandung');
      $table->unsignedBigInteger('komisariat_id')->nullable();
      $table->unsignedBigInteger('rayon_id')->nullable();
      $table->unsignedBigInteger('kategori_agenda_id')->nullable();
      $table->unsignedBigInteger('sc_id')->nullable();
      $table->unsignedBigInteger('oc_id')->nullable();
      $table->timestamp('dateTime')->nullable();
      $table->string('tempat')->nullable();
      $table->string('tingkat')->nullable();

      // ketika sudah terlaksana harus update kegiatan,
      $table->integer('status_terlaksana')->default('Belum Terlaksana');
      $table->string('jumlah_peserta')->nullable();
      $table->text('peserta')->nullable();
      $table->string('evaluasi')->nullable();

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
    Schema::dropIfExists('agendas');
  }
};
