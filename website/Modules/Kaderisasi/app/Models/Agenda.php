<?php

namespace Modules\Kaderisasi\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Modules\Master\Models\KategoriAgenda;
use Modules\Master\Models\Komisariat;
use Modules\Master\Models\Rayon;

// use Modules\Kaderisasi\Database\Factories\AgendaFactory;

class Agenda extends Model
{
  use HasFactory;

  use SoftDeletes;
  protected $guarded = [];
  protected static function booted()
  {
    static::creating(function ($data) {
      $data->uuid = (string) Str::uuid();
    });
  }


  public function rayon()
  {
    return $this->belongsTo(Rayon::class);
  }

  public function komisariat()
  {
    return $this->belongsTo(Komisariat::class);
  }

  public function kategoriAgenda()
  {
    return $this->belongsTo(KategoriAgenda::class);
  }
}
