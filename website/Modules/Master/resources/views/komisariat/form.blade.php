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

      <form action="{{ route('komisariat.store') }}" method="POST" enctype="multipart/form-data" class="card-body">
        @csrf

        <div class="mb-3">
          <label for="nama_komisariat" class="form-label">Nama Komisariat</label>
          <input type="text" name="nama_komisariat" id="nama_komisariat"
            class="form-control @error('nama_komisariat') is-invalid @enderror"
            value="{{ old('nama_komisariat', $data->nama_komisariat ?? '') }}" required
            placeholder="nama komisariat . . .">
          @error('nama_komisariat')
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
          <label for="kampus" class="form-label">Asal Kampus</label>
          <input type="text" name="kampus" id="kampus" class="form-control @error('kampus') is-invalid @enderror"
            value="{{ old('kampus', $data->kampus ?? '') }}" required placeholder="nama kampus . . .">
          @error('kampus')
            <div class="invalid-feedback text-danger">{{ $message }}</div>
          @enderror
        </div>

        <div class="text-center">
          <input type="hidden" name="id" value="{{ $data->id ?? '' }}">
          <input type="hidden" name="uuid" value="{{ $data->uuid ?? '' }}">
          <a href="{{ route('komisariat.index') }}" class="btn btn-sm btn-warning">Kembali</a>
          <button type="submit" class="btn btn-sm btn-primary">Simpan
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- END row -->
@endsection
