<?php

namespace Modules\Master\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KomisariatRequest extends FormRequest
{
  public function rules() : array
  {
    return [
      'nama_komisariat' => 'required|string|max:255',
      'kampus' => 'required|string|max:255',
      'status_lembaga_id' => 'required',
    ];
  }

  public function messages() : array
  {
    return [
      'nama_komisariat.required' => 'Nama komisariat wajib diisi.',
      'nama_komisariat.string' => 'Nama komisariat harus berisi kan huruf.',
      'nama_komisariat.max:255' => 'Nama komisariat maksimal 255 karakter.',

      'kampus.required' => 'Nama kampus wajib diisi.',
      'kampus.string' => 'Nama kampus harus berisi kan huruf.',
      'kampus.max:255' => 'Nama kampus maksimal 255 karakter.',
      'status_lembaga_id.required' => 'status wajib diisi.',
    ];
  }
  public function authorize() : bool
  {
    return true;
  }
}
