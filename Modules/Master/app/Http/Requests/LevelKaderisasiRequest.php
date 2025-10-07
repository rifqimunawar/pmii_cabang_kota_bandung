<?php

namespace Modules\Master\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LevelKaderisasiRequest extends FormRequest
{
  public function rules() : array
  {
    return [
      'level_kaderisasi' => 'required|string|max:255',
    ];
  }

  public function messages() : array
  {
    return [
      'level_kaderisasi.required' => 'Level Kaderisassi wajib diisi.',
      'level_kaderisasi.string' => 'Level Kaderisassi harus berisi kan huruf.',
      'level_kaderisasi.max:255' => 'Level Kaderisassi maksimal 255 karakter.',
    ];
  }
  public function authorize() : bool
  {
    return true;
  }
}
