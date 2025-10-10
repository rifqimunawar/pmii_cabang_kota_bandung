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
    Schema::create('artikels', function (Blueprint $table) {
      $table->id();
      $table->uuid('uuid')->unique()->index();
      $table->string('title');
      $table->string('slug')->nullable();
      $table->longText('content')->nullable();

      $table->unsignedBigInteger('author_id')->nullable();
      $table->unsignedBigInteger('kategori')->nullable();
      $table->unsignedBigInteger('editor_id')->nullable();
      $table->integer('views')->default(0);
      $table->integer('status')->default(0);

      $table->timestamp('published_at')->nullable();
      $table->string('cover_image')->nullable();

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
    Schema::dropIfExists('artikels');
  }
};
