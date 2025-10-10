<?php

namespace Modules\Kaderisasi\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ImportKaderRequest extends FormRequest
{
  public function rules() : array
  {
    return [
      'nama_lengkap' => 'required|string|max:255',
      'nim_nik' => 'required|numeric|digits_between:10,20|unique:kaders,nim_nik',
      'jk' => 'nullable|string|in:L,P',
      'tempat_lahir' => 'nullable|string|max:255',
      'tgl_lahir' => 'nullable|date',
      'alamat' => 'nullable|string|max:500',
      'alamat_domisili' => 'nullable|string|max:500',
      'sma' => 'nullable|string|max:255',
      'thn_lulus_sma' => 'nullable|digits:4',
      'thn_kuliah' => 'nullable|digits:4',
      'prodi' => 'nullable|string|max:255',
      'thn_mapaba' => 'nullable|digits:4',
      'no_telp' => ['nullable', 'regex:/^(\+62|08)[0-9]{8,15}$/'],
      'thn_pkd' => 'nullable|digits:4',
      'thn_pkl' => 'nullable|digits:4',
      'thn_pkn' => 'nullable|digits:4',
      'email' => 'nullable|unique:users,',
      'level_kaderisasi_id' => 'nullable,',
    ];
  }

  public function messages() : array
  {
    return [
      'nama_lengkap.required' => 'Nama wajib diisi.',
      'nama_lengkap.string' => 'Nama harus berupa huruf.',
      'nama_lengkap.max' => 'Nama maksimal 255 karakter.',
      'nim_nik.required' => 'NIM/NIK wajib diisi.',
      'nim_nik.numeric' => 'NIM/NIK harus berupa angka.',
      'nim_nik.digits_between' => 'NIM/NIK minimal 10 digit dan maksimal 20 digit.',
      'nim_nik.unique' => 'NIM/NIK sudah terdaftar.',
      'email.unique' => 'Email sudah terdaftar.',
      'no_telp.regex' => 'Nomor telepon harus diawali dengan 08 atau +62 dan minimal 10 digit.',
    ];
  }
  public function authorize() : bool
  {
    return true;
  }
}
