<?php

namespace Modules\Kaderisasi\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KaderRequest extends FormRequest
{

  public function rules() : array
  {
    $id = $this->id ?? null;
    return [
      'fullname' => 'required|string|max:255',
      'komisariat_id' => 'required|integer',
      'rayon_id' => 'required|integer',
      'user_id' => 'nullable|integer',
      'level_kaderisasi_id' => 'nullable|integer',
      'nim_nik' => 'required|numeric|digits_between:10,20|unique:kaders,nim_nik,' . $id,
      'jk' => 'nullable|string|in:L,P',
      'tempat_lahir' => 'nullable|string|max:255',
      'tgl_lahir' => 'nullable|date',
      'alamat' => 'nullable|string|max:500',
      'sma' => 'nullable|string|max:255',
      'thn_lulus_sma' => 'nullable|digits:4',
      'thn_masuk' => 'nullable|digits:4',
      'thn_mapaba' => 'nullable|digits:4',
      'thn_pkd' => 'nullable|digits:4',
      'thn_pkl' => 'nullable|digits:4',
      'thn_pkn' => 'nullable|digits:4',
    ];
  }

  public function messages() : array
  {
    return [
      'fullname.required' => 'Nama wajib diisi.',
      'fullname.string' => 'Nama harus berupa huruf.',
      'fullname.max' => 'Nama maksimal 255 karakter.',
      'komisariat_id.required' => 'Komisariat wajib diisi.',
      'rayon_id.required' => 'Rayon wajib diisi.',
      'nim_nik.required' => 'NIM/NIK wajib diisi.',
      'nim_nik.numeric' => 'NIM/NIK harus berupa angka.',
      'nim_nik.digits_between' => 'NIM/NIK minimal 10 digit dan maksimal 20 digit.',
      'nim_nik.unique' => 'NIM/NIK sudah terdaftar.',
    ];
  }

  public function authorize() : bool
  {
    return true;
  }
}
