<?php

namespace Modules\Kaderisasi\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Modules\Master\Models\Komisariat;
use Modules\Master\Models\LevelKaderisasi;
use Modules\Master\Models\Rayon;

// use Modules\Kaderisasi\Database\Factories\KaderFactory;

class Kader extends Model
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
  public function rayon()
  {
    return $this->belongsTo(Rayon::class, 'rayon_id');
  }
  public function kaderisasi()
  {
    return $this->belongsTo(LevelKaderisasi::class, 'level_kaderisasi_id');
  }
  public function user()
  {
    return $this->belongsTo(User::class, 'user_id');
  }
}
