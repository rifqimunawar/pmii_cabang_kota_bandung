@extends('settings::layouts.master')
@php
  use App\Helpers\Fungsi;
  use app\Helpers\GetSettings;
@endphp
@section('breadcrumb')
  <a href="" class="text-blue-600 no-underline">Kaderisasi</a>
  <span>/</span>
  <span>Data Kader</span>
@endsection

@section('content-module')
  <!-- BEGIN row -->
  <div class="row justify-content-center">
    <div class="row col-md-12 card rounded">
      <div class="mb-3 text-center card-header rounded">
        <h4>{{ $title ?? '-' }}</h4>
      </div>

      <form action="{{ route('kader.store') }}" method="POST" enctype="multipart/form-data" class="card-body row">
        @csrf

        <div class="mb-3 col-md-6">
          <label for="fullname" class="form-label">Nama Lengkap</label>
          <input type="text" name="fullname" id="fullname"
            class="form-control @error('fullname') is-invalid @enderror"
            value="{{ old('fullname', $data->fullname ?? '') }}" required placeholder="isikan nama . . .">
          @error('fullname')
            <div class="invalid-feedback text-danger">{{ $message }}</div>
          @enderror
        </div>
        <div class="mb-3 col-md-6">
          <label for="nim_nik" class="form-label">NIM / NIK</label>
          <input type="number" name="nim_nik" id="nim_nik" class="form-control @error('nim_nik') is-invalid @enderror"
            value="{{ old('nim_nik', $data->nim_nik ?? '') }}" placeholder="isikan NIM atau NIK . . .">
          @error('nim_nik')
            <div class="invalid-feedback text-danger">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3 col-md-6">
          <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
          <input type="text" name="tempat_lahir" id="tempat_lahir"
            class="form-control @error('tempat_lahir') is-invalid @enderror"
            value="{{ old('tempat_lahir', $data->tempat_lahir ?? '') }}" placeholder="isikan tempat lahir . . .">
          @error('tempat_lahir')
            <div class="invalid-feedback text-danger">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3 col-md-6">
          <label for="tgl_lahir" class="form-label">Tanggal Lahir</label>
          <input type="date" name="tgl_lahir" id="tgl_lahir"
            class="form-control @error('tgl_lahir') is-invalid @enderror"
            value="{{ old('tgl_lahir', isset($data->tgl_lahir) ? \Carbon\Carbon::parse($data->tgl_lahir)->format('Y-m-d') : '') }}">
          @error('tgl_lahir')
            <div class="invalid-feedback text-danger">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3 col-md-12">
          <label for="alamat" class="form-label">Alamat Lengkap</label>
          <textarea name="alamat" id="alamat" rows="3" class="form-control @error('alamat') is-invalid @enderror"
            placeholder="isikan alamat lengkap . . .">{{ old('alamat', $data->alamat ?? '') }}</textarea>
          @error('alamat')
            <div class="invalid-feedback text-danger">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3 col-md-6">
          <label for="sma" class="form-label">Asal SMA / MA / SMK</label>
          <input type="text" name="sma" id="sma" class="form-control @error('sma') is-invalid @enderror"
            value="{{ old('sma', $data->sma ?? '') }}" placeholder="isikan asal sekolah . . .">
          @error('sma')
            <div class="invalid-feedback text-danger">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3 col-md-6">
          <label for="thn_lulus_sma" class="form-label">Tahun Lulus SMA</label>
          <input type="number" name="thn_lulus_sma" id="thn_lulus_sma"
            class="form-control @error('thn_lulus_sma') is-invalid @enderror"
            value="{{ old('thn_lulus_sma', $data->thn_lulus_sma ?? '') }}" placeholder="contoh: 2021">
          @error('thn_lulus_sma')
            <div class="invalid-feedback text-danger">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3 col-md-6">
          <label for="thn_masuk" class="form-label">Tahun Kuliah</label>
          <select name="thn_masuk" id="thn_masuk" class="form-select @error('thn_masuk') is-invalid @enderror" required>
            <option value="" disabled {{ old('thn_masuk', $data->thn_masuk ?? '') == '' ? 'selected' : '' }}>--
              pilih --</option>
            @foreach ($dataTahun as $item)
              <option value="{{ $item->tahun }}"
                {{ old('thn_masuk', $data->thn_masuk ?? '') == $item->tahun ? 'selected' : '' }}>
                {{ $item->tahun }}
              </option>
            @endforeach
          </select>
          @error('thn_masuk')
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
          <label for="jk" class="form-label">Jenis Kelamin</label>
          <select name="jk" id="jk" class="form-select @error('jk') is-invalid @enderror" required>
            <option value="" disabled {{ old('jk', $data->jk ?? '') == '' ? 'selected' : '' }}>-- pilih --
            </option>
            <option value="L" {{ old('jk', $data->jk ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
            <option value="P" {{ old('jk', $data->jk ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
          </select>
          @error('jk')
            <div class="invalid-feedback text-danger">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3 col-md-6">
          <label for="komisariat_id" class="form-label">Komisariat</label>
          <select name="komisariat_id" id="komisariat_id"
            class="form-select @error('komisariat_id') is-invalid @enderror" required>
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
          <select name="rayon_id" id="rayon_id" class="form-select @error('rayon_id') is-invalid @enderror" required>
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
          <label for="level_kaderisasi_id" class="form-label">Level Kaderisasi</label>
          <select name="level_kaderisasi_id" id="level_kaderisasi_id"
            class="form-select @error('level_kaderisasi_id') is-invalid @enderror" required>
            <option value="" disabled
              {{ old('level_kaderisasi_id', $data->level_kaderisasi_id ?? '') == '' ? 'selected' : '' }}>--
              pilih --</option>
            @foreach ($dataLevelKaderisasi as $item)
              <option value="{{ $item->id }}"
                {{ old('level_kaderisasi_id', $data->level_kaderisasi_id ?? '') == $item->id ? 'selected' : '' }}>
                {{ $item->level_kaderisasi }}
              </option>
            @endforeach
          </select>
          @error('level_kaderisasi_id')
            <div class="invalid-feedback text-danger">{{ $message }}</div>
          @enderror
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
