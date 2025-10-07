@extends('settings::layouts.master')
@php
  use App\Helpers\Fungsi;
  use app\Helpers\GetSettings;
@endphp
@section('breadcrumb')
  <a href="" class="text-blue-600 no-underline">Master</a>
  <span>/</span>
  <span>Jenjang</span>
@endsection

@section('content-module')
  <!-- BEGIN row -->
  <div class="row justify-content-center">
    <div class="row col-md-6 card rounded">
      <div class="mb-3 text-center card-header rounded">
        <h4>{{ $title ?? '-' }}</h4>
      </div>

      <form action="{{ route('rayon.store') }}" method="POST" enctype="multipart/form-data" class="card-body">
        @csrf

        <div class="mb-3">
          <label for="nama_rayon" class="form-label">Rayon</label>
          <input type="text" name="nama_rayon" id="nama_rayon"
            class="form-control @error('nama_rayon') is-invalid @enderror"
            value="{{ old('nama_rayon', $data->nama_rayon ?? '') }}" required placeholder="Rayon . . .">
          @error('nama_rayon')
            <div class="invalid-feedback text-danger">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="status_lembaga_id" class="form-label">Status Lembaga</label>
          <select name="status_lembaga_id" id="status_lembaga_id"
            class="form-control @error('status_lembaga_id') is-invalid @enderror" required>
            <option value="">-- Pilih --</option>
            @foreach ($dataStatusLembaga as $item)
              <option value="{{ $item->id }}"
                {{ old('status_lembaga_id', $data->status_lembaga_id ?? '') == $item->id ? 'selected' : '' }}>
                {{ $item->status }}
              </option>
            @endforeach
          </select>
          @error('status_lembaga_id')
            <div class="invalid-feedback text-danger">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="fakultas" class="form-label">Fakultas</label>
          <input type="text" name="fakultas" id="fakultas"
            class="form-control @error('fakultas') is-invalid @enderror"
            value="{{ old('fakultas', $data->fakultas ?? '') }}" required placeholder="Fakultas . . .">
          @error('fakultas')
            <div class="invalid-feedback text-danger">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="komisariat_id" class="form-label">Komisariat</label>
          <select name="komisariat_id" id="komisariat_id"
            class="form-control @error('komisariat_id') is-invalid @enderror" required>
            <option value="">-- Pilih Komisariat --</option>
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

        <div class="text-center">
          <input type="hidden" name="id" value="{{ $data->id ?? '' }}">
          <input type="hidden" name="uuid" value="{{ $data->uuid ?? '' }}">
          <a href="{{ route('rayon.index') }}" class="btn btn-sm btn-warning">Kembali</a>
          <button type="submit" class="btn btn-sm btn-primary">Simpan
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- END row -->
@endsection
