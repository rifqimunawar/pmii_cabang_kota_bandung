@extends('settings::layouts.master')
@php
  use App\Helpers\Fungsi;
  use app\Helpers\GetSettings;
@endphp
@section('breadcrumb')
  <a href="" class="text-blue-600 no-underline">Kaderisasi</a>
  <span>/</span>
  <span>Import Data Kader</span>
@endsection

@section('content-module')
  <!-- BEGIN row -->
  <div class="row justify-content-center">
    <div class="row col-md-12 card rounded">
      <div class="mb-3 text-center card-header rounded">
        <h4>{{ $title ?? '-' }}</h4>
      </div>

      <form action="{{ route('kader.import.excel.store') }}" method="POST" enctype="multipart/form-data"
        class="card-body row">
        @csrf

        <div class="mb-3 col-md-6">
          <label for="komisariat_id" class="form-label">Komisariat</label>
          <select name="komisariat_id" id="komisariat_id" class="form-select @error('komisariat_id') is-invalid @enderror"
            required>
            <option value="" disabled
              {{ old('komisariat_id', $data->komisariat_id ?? '') == '' ? 'selected' : '' }}>-- pilih --</option>
            @foreach ($dataKomisariat as $item)
              <option value="{{ $item->id }}"
                {{ old('komisariat_id', $data->komisariat_id ?? '') == $item->id ? 'selected' : '' }}>
                {{ $item->nama_komisariat }}
              </option>
            @endforeach
          </select>
          @error('komisariat_id')
            <div class="invalid-feedback text-danger">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3 col-md-6">
          <label for="rayon_id" class="form-label">Rayon</label>
          <select name="rayon_id" id="rayon_id" class="form-select @error('rayon_id') is-invalid @enderror">
            <option value="" disabled {{ old('rayon_id', $data->rayon_id ?? '') == '' ? 'selected' : '' }}>--
              pilih --</option>
            @foreach ($dataRayon as $item)
              <option value="{{ $item->id }}"
                {{ old('rayon_id', $data->rayon_id ?? '') == $item->id ? 'selected' : '' }}>
                {{ $item->nama_rayon }}
              </option>
            @endforeach
          </select>
          @error('rayon_id')
            <div class="invalid-feedback text-danger">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3 col-md-6">
          <label for="thn_mapaba" class="form-label">Tahun Mapaba</label>
          <select name="thn_mapaba" id="thn_mapaba" class="form-select @error('thn_mapaba') is-invalid @enderror"
            required>
            <option value="" disabled {{ old('thn_mapaba', $data->thn_mapaba ?? '') == '' ? 'selected' : '' }}>--
              pilih --</option>
            @foreach ($dataTahun as $item)
              <option value="{{ $item->tahun }}"
                {{ old('thn_mapaba', $data->thn_mapaba ?? '') == $item->tahun ? 'selected' : '' }}>
                {{ $item->tahun }}
              </option>
            @endforeach
          </select>
          @error('thn_mapaba')
            <div class="invalid-feedback text-danger">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3 col-md-6">
          <label for="excel" class="form-label">File Excel</label>
          <input type="file" name="excel" id="excel" class="form-control @error('excel') is-invalid @enderror">

          @error('excel')
            <div class="invalid-feedback text-danger">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3 col-md-12">

          @if (session('success'))
            <div class="alert alert-success mt-3">
              {{ session('success') }}
            </div>
          @endif

          @if (session('errorList'))
            <div class="alert alert-danger mt-3">
              <strong>Beberapa data gagal diimport:</strong>
              <ul class="mt-2">
                @foreach (session('errorList') as $error)
                  <li>
                    <strong>Baris {{ $error['row'] }} ({{ $error['nama_lengkap'] ?? '-' }}):</strong>
                    <ul>
                      @foreach ($error['errors'] as $msg)
                        <li>{{ $msg }}</li>
                      @endforeach
                    </ul>
                  </li>
                @endforeach
              </ul>
            </div>
          @endif




          <label for="excel" class="form-label fw-bold">Panduan Import File Excel</label>
          <ol class="mb-2">
            <li>File yang diterima hanya berformat <strong>.xlsx</strong>.</li>
            <li>Format dan struktur kolom harus sama seperti file contoh yang bisa diunduh di sini:
              <a href="{{ asset('/file/sample_import_kader.xlsx') }}" class="text-primary">Download</a>.
            </li>
            <li>Pastikan setiap baris data pada file Excel berisi informasi lengkap berikut ini:</li>
            <ul>
              <li><strong>nama_lengkap</strong> – Nama lengkap kader.</li>
              <li><strong>nim_nik</strong> – Nomor Induk Mahasiswa (NIM) atau Nomor Induk Kependudukan (NIK).</li>
              <li><strong>jk</strong> – Jenis kelamin, diisi dengan <code>L</code> (Laki-laki) atau <code>P</code>
                (Perempuan).</li>
              <li><strong>tempat_lahir</strong> – Nama kota atau kabupaten tempat lahir kader.</li>
              <li><strong>tgl_lahir</strong> – Tanggal lahir dengan format <code>Tahun-Bulan-Tanggal</code>, contoh:
                <code>2000-05-01</code>.
              </li>
              <li><strong>alamat</strong> – Alamat sesuai dengan identitas (KTP).</li>
              <li><strong>alamat_domisili</strong> – Alamat tempat tinggal saat ini (jika berbeda dengan KTP).</li>
              <li><strong>sma</strong> – Nama sekolah menengah atas asal kader.</li>
              <li><strong>thn_lulus_sma</strong> – Tahun kelulusan dari SMA.</li>
              <li><strong>thn_kuliah</strong> – Tahun masuk kuliah.</li>
              <li><strong>jurusan</strong> – Jurusan atau program studi saat ini.</li>
              <li><strong>email</strong> – Alamat email aktif kader.</li>
              <li><strong>no_telp</strong> – Nomor telepon atau WhatsApp aktif, diawali dengan <code>08</code> atau
                <code>+62</code>.
              </li>
            </ul>
            <li>Setiap baris akan otomatis dibuatkan akun <strong>user</strong> dengan:
              <ul>
                <li>Email otomatis berdasarkan nama: <em>namakader@pmii.com</em></li>
                <li>Username dan password awal = NIM/NIK</li>
              </ul>
            </li>
          </ol>
        </div>


        <div class="text-center">
          <input type="hidden" name="id" value="{{ $data->id ?? '' }}">
          <input type="hidden" name="uuid" value="{{ $data->uuid ?? '' }}">
          <a href="{{ route('kader.index') }}" class="btn btn-sm btn-warning">Kembali</a>
          <button type="submit" class="btn btn-sm btn-primary">Simpan
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- END row -->
@endsection
