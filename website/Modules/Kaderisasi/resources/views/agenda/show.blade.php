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
    <div class="col-md-12 card rounded">
      <div class="card-header text-center mb-3">
        <h4>{{ $title ?? 'Form Agenda' }}</h4>
      </div>

      <div class="card-body">
        <table class="table table-bordered">
          <tr>
            <th>Judul Agenda</th>
            <td>{{ $data->title }}</td>
          </tr>
          <tr>
            <th>Cabang</th>
            <td>{{ $data->cabang }}</td>
          </tr>
          <tr>
            <th>Komisariat</th>
            <td>{{ optional($data->komisariat)->name ?? '-' }}</td>
          </tr>
          <tr>
            <th>Rayon</th>
            <td>{{ optional($data->rayon)->name ?? '-' }}</td>
          </tr>
          <tr>
            <th>Kategori Agenda</th>
            <td>{{ optional($data->kategoriAgenda)->name ?? '-' }}</td>
          </tr>
          <tr>
            <th>Tempat</th>
            <td>{{ $data->tempat ?? '-' }}</td>
          </tr>
          <tr>
            <th>Waktu</th>
            <td>{{ \Carbon\Carbon::parse($data->dateTime)->translatedFormat('d F Y, H:i') }}</td>
          </tr>
          <tr>
            <th>Tingkat</th>
            <td>{{ $data->tingkat ?? '-' }}</td>
          </tr>
          <tr>
            <th>Status</th>
            <td>
              @if ($data->status_terlaksana == 1)
                <span class="badge bg-success">Terlaksana</span>
              @else
                <span class="badge bg-secondary">Belum Terlaksana</span>
              @endif
            </td>
          </tr>
          <tr>
            <th>Evaluasi</th>
            <td>{{ $data->evaluasi ?? '-' }}</td>
          </tr>
          <tr>
            <th>Jumlah Peserta</th>
            <td>{{ $data->jumlah_peserta ?? count($dataPeserta) }}</td>
          </tr>
          <tr>
            <th>Peserta</th>
            <td>
              <ul class="mb-0">
                @forelse ($dataPeserta as $peserta)
                  <li>{{ $peserta->fullname ?? 'N/A' }}</li>
                @empty
                  <li><em>Belum ada peserta</em></li>
                @endforelse
              </ul>
            </td>
          </tr>
        </table>
      </div>


    </div>
  </div>
@endsection
