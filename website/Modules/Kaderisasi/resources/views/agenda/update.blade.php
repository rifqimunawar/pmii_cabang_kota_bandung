@extends('settings::layouts.master')
@php
  use App\Helpers\Fungsi;
  use App\Helpers\GetSettings;
@endphp

@section('breadcrumb')
  <a href="" class="text-blue-600 no-underline">Master</a>
  <span>/</span>
  <span>Agenda</span>
@endsection

@section('content-module')
  <div class="row justify-content-center">
    <div class="col-md-6 card rounded">
      <div class="card-header text-center mb-3">
        <h4>{{ $title ?? 'Form Agenda' }}</h4>
      </div>


      <form action="{{ route('agenda.store') }}" method="POST" enctype="multipart/form-data" class="card-body">
        @csrf
        <div class="mb-3">
          <label for="jumlah_peserta" class="form-label">Jumlah Peserta</label>
          <input type="number" name="jumlah_peserta" id="jumlah_peserta"
            class="form-control @error('jumlah_peserta') is-invalid @enderror"
            value="{{ old('jumlah_peserta', $data->jumlah_peserta ?? '') }}" required placeholder="Jumlah . . .">
          @error('jumlah_peserta')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mt-3 mb-4">
          <label for="peserta">Peserta Kegiatan:</label>
          <select name="peserta[]" id="peserta" class="form-select" multiple required>
            @foreach ($dataKader as $item)
              <option value="{{ $item->id }}"
                {{ in_array($item->id, old('peserta', $data->peserta ?? [])) ? 'selected' : '' }}>
                {{ $item->fullname }}
              </option>
            @endforeach
          </select>
          @error('peserta')
            <div class="text-danger small">{{ $message }}</div>
          @enderror
        </div>


        <div class="mb-3">
          <label for="evaluasi" class="form-label">Evaluasi</label>
          <textarea name="evaluasi" id="evaluasi" class="form-control" cols="30" rows="10">{{ old('evaluasi', $data->jumlah_peserta ?? '') }}</textarea>
          @error('evaluasi')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mt-3 mb-4">
          <label for="status_terlaksana">Status Terlakasana:</label>
          <select name="status_terlaksana" id="status_terlaksana" class="form-select" required>
            <option value="Belum Terlaksana"
              {{ old('status_terlaksana', $data->status_terlaksana ?? '') == 'Belum Terlaksana' ? 'selected' : '' }}>
              Belum Terlaksana
            </option>
            <option value="Terlaksana"
              {{ old('status_terlaksana', $data->status_terlaksana ?? '') == 'Terlaksana' ? 'selected' : '' }}>
              Terlaksana
            </option>
          </select>
          @error('status_terlaksana')
            <div class="text-danger small">{{ $message }}</div>
          @enderror
        </div>


        {{-- Tombol & hidden fields --}}
        <div class="text-center">
          <input type="hidden" name="id" value="{{ $data->id ?? '' }}">
          <input type="hidden" name="uuid" value="{{ $data->uuid ?? '' }}">
          <input type="hidden" name="title" value="{{ $data->title ?? '' }}">
          <input type="hidden" name="cabang" value="{{ $data->cabang ?? '' }}">
          <input type="hidden" name="komisariat_id" value="{{ $data->komisariat_id ?? '' }}">
          <input type="hidden" name="rayon_id" value="{{ $data->rayon_id ?? '' }}">
          <input type="hidden" name="kategori_agenda_id" value="{{ $data->kategori_agenda_id ?? '' }}">
          <input type="hidden" name="sc_id" value="{{ $data->sc_id ?? '' }}">
          <input type="hidden" name="oc_id" value="{{ $data->oc_id ?? '' }}">
          <input type="hidden" name="dateTime" value="{{ $data->dateTime ?? '' }}">
          <input type="hidden" name="tempat" value="{{ $data->tempat ?? '' }}">
          <input type="hidden" name="tingkat" value="{{ $data->tingkat ?? '' }}">
          <a href="{{ route('agenda.index') }}" class="btn btn-sm btn-warning">Kembali</a>
          <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
        </div>

      </form>
    </div>
  </div>
@endsection

@push('styles')
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endpush

@push('scripts')
  <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/js/select2.min.js"></script>
  <script>
    $(document).ready(function() {
      console.log('jQuery loaded:', typeof $ !== 'undefined');
      console.log('Select2 loaded:', typeof $.fn.select2);

      $('#peserta').select2({
        placeholder: "-- Pilih Peserta --",
        allowClear: true,
        width: '100%'
      });
    });
  </script>
@endpush
