<?php

namespace Modules\Master\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RayonRequest extends FormRequest
{
  public function rules() : array
  {
    return [
      'nama_rayon' => 'required|string|max:255',
      'fakultas' => 'required|string|max:255',
      'komisariat_id' => 'required',
      'status_lembaga_id' => 'required',
    ];
  }

  public function messages() : array
  {
    return [
      'nama_rayon.required' => 'Nama rayon wajib diisi.',
      'nama_rayon.string' => 'Nama rayon harus berisi kan huruf.',
      'nama_rayon.max:255' => 'Nama rayon maksimal 255 karakter.',
      'fakultas.required' => 'Fakultas wajib diisi.',
      'fakultas.string' => 'Fakultas harus berisi kan huruf.',
      'fakultas.max:255' => 'Fakultas maksimal 255 karakter.',

      'komisariat_id.required' => 'komisariat wajib diisi.',
      'status_lembaga_id.required' => 'status wajib diisi.',
    ];
  }
  public function authorize() : bool
  {
    return true;
  }
}
