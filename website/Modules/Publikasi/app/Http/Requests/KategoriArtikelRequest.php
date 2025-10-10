<?php

namespace Modules\Publikasi\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KategoriArtikelRequest extends FormRequest
{
  public function rules() : array
  {
    return [
      'name' => 'required|string|max:255',
    ];
  }

  public function messages() : array
  {
    return [
      'name.required' => 'Nama kategori wajib diisi.',
      'name.string' => 'Nama kategori harus berisi kan huruf.',
      'name.max:255' => 'Nama kategori maksimal 255 karakter.',

    ];
  }
  public function authorize() : bool
  {
    return true;
  }
}
