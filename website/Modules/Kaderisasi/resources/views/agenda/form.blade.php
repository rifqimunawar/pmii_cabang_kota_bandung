@extends('settings::layouts.master')
@php
  use App\Helpers\Fungsi;
  use App\Helpers\GetSettings;
@endphp

@section('breadcrumb')
  <a href="" class="text-blue-600 no-underline">Kaderisasi</a>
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

        {{-- Nama Kegiatan --}}
        <div class="mb-3">
          <label for="title" class="form-label">Nama Kegiatan</label>
          <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
            value="{{ old('title', $data->title ?? '') }}" required placeholder="nama kegiatan . . .">
          @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        {{-- Tingkat Penyelenggara (radio) --}}
        <div id="tingkat_penyelenggara" class="d-flex justify-content-between mb-3">
          @php
            $oldTingkat = old('tingkat', $data->tingkat ?? '');
          @endphp

          <div class="form-check">
            <input class="form-check-input" type="radio" name="tingkat" id="radioCabang" value="cabang"
              {{ $oldTingkat === 'cabang' ? 'checked' : '' }}>
            <label class="form-check-label" for="radioCabang">Cabang</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="tingkat" id="radioKomisariat" value="komisariat"
              {{ $oldTingkat === 'komisariat' ? 'checked' : '' }}>
            <label class="form-check-label" for="radioKomisariat">Komisariat</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="tingkat" id="radioRayon" value="rayon"
              {{ $oldTingkat === 'rayon' ? 'checked' : '' }}>
            <label class="form-check-label" for="radioRayon">Rayon</label>
          </div>
        </div>

        {{-- Dropdown Komisariat --}}
        <div class="mt-3 {{ $oldTingkat === 'komisariat' ? '' : 'd-none' }}" id="select_komisariat">
          <label for="komisariat_id">Pilih Komisariat:</label>
          <select name="komisariat_id" id="komisariat_id" class="form-select">
            <option value="">-- Pilih Komisariat --</option>
            @foreach ($dataKomisariat as $item)
              <option value="{{ $item->id }}"
                {{ old('komisariat_id', $data->komisariat_id ?? '') == $item->id ? 'selected' : '' }}>
                {{ $item->nama_komisariat }}
              </option>
            @endforeach
          </select>
          @error('komisariat_id')
            <div class="text-danger small">{{ $message }}</div>
          @enderror
        </div>

        {{-- Dropdown Rayon --}}
        <div class="mt-3 {{ $oldTingkat === 'rayon' ? '' : 'd-none' }}" id="select_rayon">
          <label for="rayon_id">Pilih Rayon:</label>
          <select name="rayon_id" id="rayon_id" class="form-select">
            <option value="">-- Pilih Rayon --</option>
            @foreach ($dataRayon as $item)
              <option value="{{ $item->id }}"
                {{ old('rayon_id', $data->rayon_id ?? '') == $item->id ? 'selected' : '' }}>
                {{ $item->nama_rayon }} – {{ $item->komisariat->nama_komisariat }}
              </option>
            @endforeach
          </select>
          @error('rayon_id')
            <div class="text-danger small">{{ $message }}</div>
          @enderror
        </div>

        {{-- Kategori --}}
        <div class="mt-3 mb-4">
          <label for="kategori_agenda_id">Kategori:</label>
          <select name="kategori_agenda_id" id="kategori_agenda_id" class="form-select" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach ($kategoriAgenda as $item)
              <option value="{{ $item->id }}"
                {{ old('kategori_agenda_id', $data->kategori_agenda_id ?? '') == $item->id ? 'selected' : '' }}>
                {{ $item->nama_kategori }}
              </option>
            @endforeach
          </select>
          @error('kategori_agenda_id')
            <div class="text-danger small">{{ $message }}</div>
          @enderror
        </div>

        {{-- Waktu (datetime) --}}
        <div class="mb-3">
          <label for="dateTime" class="form-label">Waktu</label>
          <input type="datetime-local" name="dateTime" id="dateTime"
            class="form-control @error('dateTime') is-invalid @enderror"
            value="{{ old('dateTime', isset($data->dateTime) ? \Carbon\Carbon::parse($data->dateTime)->format('Y-m-d\TH:i') : '') }}"
            required>
          @error('dateTime')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        {{-- Tempat --}}
        <div class="mb-3">
          <label for="tempat" class="form-label">Lokasi Kegiatan</label>
          <input type="text" name="tempat" id="tempat" class="form-control @error('tempat') is-invalid @enderror"
            value="{{ old('tempat', $data->tempat ?? '') }}" required placeholder="lokasi kegiatan . . .">
          @error('tempat')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        {{-- SC --}}
        <div class="mt-3 mb-3">
          <label for="sc_id">SC:</label>
          <select name="sc_id" id="sc_id" class="form-select basic-single-select" required>
            <option value="">-- Pilih SC --</option>
            @foreach ($dataKader as $item)
              <option value="{{ $item->id }}" {{ old('sc_id', $data->sc_id ?? '') == $item->id ? 'selected' : '' }}>
                {{ $item->fullname }}
              </option>
            @endforeach
          </select>
          @error('sc_id')
            <div class="text-danger small">{{ $message }}</div>
          @enderror
        </div>

        {{-- OC --}}
        <div class="mt-3 mb-4">
          <label for="oc_id">OC:</label>
          <select name="oc_id" id="oc_id" class="form-select basic-single-select" required>
            <option value="">-- Pilih OC --</option>
            @foreach ($dataKader as $item)
              <option value="{{ $item->id }}"
                {{ old('oc_id', $data->oc_id ?? '') == $item->id ? 'selected' : '' }}>
                {{ $item->fullname }}
              </option>
            @endforeach
          </select>
          @error('oc_id')
            <div class="text-danger small">{{ $message }}</div>
          @enderror
        </div>

        {{-- Tombol & hidden fields --}}
        <div class="text-center">
          <input type="hidden" name="id" value="{{ $data->id ?? '' }}">
          <input type="hidden" name="uuid" value="{{ $data->uuid ?? '' }}">
          <a href="{{ route('agenda.index') }}" class="btn btn-sm btn-warning">Kembali</a>
          <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
        </div>

      </form>
    </div>
  </div>

  {{-- JavaScript untuk toggling dropdown komisariat / rayon --}}
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const radioButtons = document.querySelectorAll('input[name="tingkat"]');
      const selectKomisariat = document.getElementById('select_komisariat');
      const selectRayon = document.getElementById('select_rayon');

      function updateSelects() {
        const selected = document.querySelector('input[name="tingkat"]:checked');
        const value = selected ? selected.value : '';

        if (value === 'komisariat') {
          selectKomisariat.classList.remove('d-none');
          selectRayon.classList.add('d-none');
        } else if (value === 'rayon') {
          selectRayon.classList.remove('d-none');
          selectKomisariat.classList.add('d-none');
        } else {
          selectKomisariat.classList.add('d-none');
          selectRayon.classList.add('d-none');
        }
      }

      radioButtons.forEach(r => r.addEventListener('change', updateSelects));
      updateSelects();
    });
  </script>
@endsection
@push('styles')
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endpush

@push('scripts')
  <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/js/select2.min.js"></script>
  <script>
    $(document).ready(function() {
      $('.basic-single-select').select2();
    });
  </script>
@endpush
