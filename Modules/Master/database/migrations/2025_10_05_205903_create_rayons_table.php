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
    Schema::create('rayons', function (Blueprint $table) {
      $table->id();
      $table->uuid('uuid')->unique()->index();
      $table->string('nama_rayon');
      $table->unsignedBigInteger('komisariat_id')->nullable();
      $table->string('fakultas')->nullable();
      $table->unsignedBigInteger('status_lembaga_id')->nullable();

      $table->string('created_by')->default('unknown');
      $table->string('updated_by')->default('unknown');
      $table->string('deleted_by')->nullable();
      $table->softDeletes();
      $table->timestamps();

      $table->foreign('komisariat_id')->references('id')->on('komisariats')->onDelete('set null');
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down() : void
  {
    Schema::dropIfExists('rayons');
  }
};
