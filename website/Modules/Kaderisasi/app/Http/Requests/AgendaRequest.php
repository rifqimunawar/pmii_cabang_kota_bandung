<?php

namespace Modules\Kaderisasi\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AgendaRequest extends FormRequest
{
  public function rules() : array
  {
    return [
      'title' => 'required|string|max:255',
      'cabang' => 'nullable',
      'komisariat_id' => 'nullable',
      'rayon_id' => 'nullable',
      'kategori_agenda_id' => 'nullable',
      'sc_id' => 'nullable',
      'oc_id' => 'nullable',
      'dateTime' => 'nullable',
      'tempat' => 'nullable',
      'tingkat' => 'nullable',
      'status_terlaksana' => 'nullable',
      'jumlah_peserta' => 'nullable',
      'peserta.*' => 'exists:kaders,id',
      'evaluasi' => 'nullable',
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
