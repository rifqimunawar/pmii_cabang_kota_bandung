<?php

namespace Modules\Master\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TahunRequest extends FormRequest
{
  public function rules() : array
  {
    return [
      'tahun' => 'required|string|max:255',
    ];
  }

  public function messages() : array
  {
    return [
      'tahun.required' => 'Tahun wajib diisi.',
      'tahun.string' => 'Tahun harus berisi kan huruf.',
      'tahun.max:255' => 'Tahun maksimal 255 karakter.',

    ];
  }
  public function authorize() : bool
  {
    return true;
  }
}
