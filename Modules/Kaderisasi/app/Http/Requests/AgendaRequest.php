<?php

namespace Modules\Kaderisasi\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AgendaRequest extends FormRequest
{
  public function rules() : array
  {
    return [
      'title' => 'required|string|max:255',
    ];
  }

  public function messages() : array
  {
    return [
      'title.required' => 'Nama Agenda wajib diisi.',
      'title.string' => 'Nama Agenda harus berisi kan huruf.',
      'title.max:255' => 'Nama Agenda maksimal 255 karakter.',
    ];
  }
  public function authorize() : bool
  {
    return true;
  }
}
