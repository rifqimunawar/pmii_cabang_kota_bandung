<?php

namespace Modules\Master\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StatusLembagaRequest extends FormRequest
{
  public function rules() : array
  {
    return [
      'status' => 'required|string|min:5|max:255',
    ];
  }

  public function messages() : array
  {
    return [
      'status.required' => 'Status wajib diisi.',
      'status.string' => 'Status harus berisi huruf.',
      'status.min' => 'Status minimal 5 karakter.',
      'status.max' => 'Status maksimal 255 karakter.',
    ];
  }

  public function authorize() : bool
  {
    return true;
  }
}
