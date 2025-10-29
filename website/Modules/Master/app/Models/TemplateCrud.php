<?php
namespace Modules\Master\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

// use Modules\Master\Database\Factories\TemplateCrudFactory;

class TemplateCrud extends Model
{
    use HasFactory, HasFactory;

    use SoftDeletes;
    protected $guarded = [];
    protected static function booted()
    {
        static::creating(function ($data) {
            $data->uuid = (string) Str::uuid();
        });
    }
}
