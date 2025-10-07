<?php

namespace Modules\Master\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

// use Modules\Master\Database\Factories\RayonFactory;

class Rayon extends Model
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

  public function komisariat()
  {
    return $this->belongsTo(Komisariat::class, 'komisariat_id');
  }
  public function statusLembaga()
  {
    return $this->belongsTo(StatusLembaga::class, 'status_lembaga_id');
  }
}
