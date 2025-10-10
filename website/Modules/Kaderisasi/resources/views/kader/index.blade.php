@extends('settings::layouts.master')
@php
  use App\Helpers\Fungsi;
  use app\Helpers\GetSettings;
@endphp
@section('breadcrumb')
  <a href="" class="text-blue-600 no-underline">Kaderisasi</a>
  <span>/</span>
  <span>Agenda</span>
@endsection

@section('content-module')
  <!-- BEGIN row -->
  <div class="row card rounded">
    <div class="mb-3 text-center card-header">
      <h4>{{ $title ?? '-' }}</h4>
    </div>
    <script type="text/template" id="customAddButtonTemplate">

    </script>
    <div class="card mb-3" style="border:none !important;">

      <div class="card-body">
        <form action="{{ route('kader.index') }}" method="GET" class="row g-3 align-items-end">
          <div class="col-md-4">
            <label for="komisariat_id" class="form-label">Komisariat</label>
            <select name="komisariat_id" id="komisariat_id" class="form-select">
              <option value="">-- Semua Komisariat --</option>
              @foreach ($dataKomisariat as $item)
                <option value="{{ $item->id }}" {{ request('komisariat_id') == $item->id ? 'selected' : '' }}>
                  {{ $item->nama_komisariat }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="col-md-4">
            <label for="rayon_id" class="form-label">Rayon</label>
            <select name="rayon_id" id="rayon_id" class="form-select">
              <option value="">-- Semua Rayon --</option>
              @foreach ($dataRayon as $item)
                <option value="{{ $item->id }}" {{ request('rayon_id') == $item->id ? 'selected' : '' }}>
                  {{ $item->nama_rayon }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="col-md-4">
            <label for="level_kaderisasi_id" class="form-label">Level Kaderisasi</label>
            <select name="level_kaderisasi_id" id="level_kaderisasi_id" class="form-select">
              <option value="">-- Semua Level --</option>
              @foreach ($dataLevelKaderisasi as $item)
                <option value="{{ $item->id }}" {{ request('level_kaderisasi_id') == $item->id ? 'selected' : '' }}>
                  {{ $item->level_kaderisasi }}
                </option>
              @endforeach
            </select>
          </div>


          <div class="col-md-4">
            <label for="thn_masuk" class="form-label">Tahun Kuliah</label>
            <select name="thn_masuk" id="thn_masuk" class="form-select">
              <option value="">-- Semua Tahun --</option>
              @foreach ($dataTahun as $item)
                <option value="{{ $item->tahun }}" {{ request('thn_masuk') == $item->tahun ? 'selected' : '' }}>
                  {{ $item->tahun }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4">&emsp;</div>


          <div class="col-md-4">
            <label for="jk" class="form-label">Jenis Kelamin</label>
            <select name="jk" id="jk" class="form-select">
              <option value="">-- Semua --</option>
              <option value="L" {{ request('jk') == 'L' ? 'selected' : '' }}>Laki-laki</option>
              <option value="P" {{ request('jk') == 'P' ? 'selected' : '' }}>Perempuan</option>
            </select>
          </div>


          <div class="col-12 d-flex justify-content-between mt-3">
            <div>
              <a href="{{ route('kader.export.print', request()->query()) }}" class="btn btn-secondary" target="_blank">
                <i class="fa fa-print"></i> Print
              </a>
              <a href="{{ route('kader.export.excel', request()->query()) }}" class="btn btn-success me-2">
                <i class="fa fa-file-excel"></i> Export Excel
              </a>
              <a href="{{ route('kader.export.pdf', request()->query()) }}" class="btn btn-danger me-2" target="_blank">
                <i class="fa fa-file-pdf"></i> PDF
              </a>
            </div>

            <div>

              <button type="submit" class="btn btn-info">
                <i class="fa fa-filter me-1"></i> Filter
              </button>
              <a href="{{ route('kader.create') }}" class="btn btn-primary mr-3"> <i class="fa fa-plus"
                  style="font-size: 14px; color: white;"></i> Tambah</a>
              <a href="{{ route('kader.import.excel') }}" class="btn btn-warning mr-3"> <i class="fa fa-file-excel"></i>
                Import Excel</a>
            </div>
          </div>
        </form>
      </div>
    </div>


    <table id="datatableDefault" class="table text-nowrap w-100">
      <thead>
        <tr>
          <th>No.</th>
          <th>Nama</th>
          <th>NIM</th>
          <th>Komisariat</th>
          <th>Kaderisasi</th>
          <th class="text-center">#</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($data as $item)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->fullname ?? '-' }}</td>
            <td>{{ $item->nim_nik ?? '-' }}</td>
            <td>{{ $item->komisariat->nama_komisariat ?? '-' }}</td>
            <td>{{ $item->kaderisasi->level_kaderisasi ?? '-' }}</td>
            <td class="text-center">
              <a href="{{ route('kader.edit', $item->uuid) }}" style="text-decoration: none;">
                <i class="fa fa-pencil-square" style="font-size: 16px; margin-right:5px; color: blue;"></i>
              </a>
              <a href="{{ route('kader.destroy', $item->id) }}" data-confirm-delete="true"
                style="text-decoration: none;">
                <i class="fa fa-trash mx-2" style="font-size: 16px; color: red;"></i>
              </a>
            </td>
          </tr>
        @endforeach

      </tbody>
    </table>

  </div>
  <!-- END row -->
  <script>
    document.getElementById('komisariat_id').addEventListener('change', function() {
      const komisariatId = this.value;
      const rayonSelect = document.getElementById('rayon_id');
      rayonSelect.innerHTML = '<option value="">-- Semua Rayon --</option>';

      if (!komisariatId) return;

      fetch(`/ajx_get/rayon_by_komi/${komisariatId}`)
        .then(response => response.json())
        .then(data => {
          data.forEach(item => {
            const option = document.createElement('option');
            option.value = item.id;
            option.textContent = item.nama_rayon;
            rayonSelect.appendChild(option);
          });
        })
        .catch(err => console.error('Error fetching rayon:', err));
    });
  </script>
@endsection
