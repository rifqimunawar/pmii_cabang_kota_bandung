<?php

namespace Modules\Master\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KategoriAgendaRequest extends FormRequest
{
  public function rules() : array
  {
    return [
      'nama_kategori' => 'required|string|max:255',
    ];
  }

  public function messages() : array
  {
    return [
      'nama_kategori.required' => 'Kategori wajib diisi.',
      'nama_kategori.string' => 'Kategori harus berisi kan huruf.',
      'nama_kategori.max:255' => 'Kategori maksimal 255 karakter.',
    ];
  }

  /**
   * Determine if the user is authorized to make this request.
   */
  public function authorize() : bool
  {
    return true;
  }
}
