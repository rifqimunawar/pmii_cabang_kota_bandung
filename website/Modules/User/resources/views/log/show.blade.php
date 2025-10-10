@extends('settings::layouts.master')
@php
  use App\Helpers\Fungsi;
  use App\Helpers\GetSettings;
@endphp

@section('breadcrumb')
  <a href="" class="text-blue-600 no-underline">User</a>
  <span>/</span>
  <a href="" class="text-blue-600 no-underline">Log Activity</a>
  <span>/</span>
  <span>Detail</span>
@endsection

@section('content-module')
  <!-- BEGIN row -->
  <div class="row card rounded shadow-sm">
    <div class="mb-3 text-center card-header">
      <h4>{{ $title ?? 'Detail Log Activity' }}</h4>
    </div>

    <div class="card-body">
      <table class="table table-bordered table-striped">
        <tr>
          <th style="width: 250px;">User ID</th>
          <td>{{ $data->user_id ?? '-' }}</td>
        </tr>
        <tr>
          <th>Username</th>
          <td>{{ $data->username ?? '-' }}</td>
        </tr>
        <tr>
          <th>Activity</th>
          <td>{{ $data->activity ?? '-' }}</td>
        </tr>
        <tr>
          <th>Model Type</th>
          <td>{{ $data->model_type ?? '-' }}</td>
        </tr>
        <tr>
          <th>Model ID</th>
          <td>{{ $data->model_id ?? '-' }}</td>
        </tr>
        <tr>
          <th>Changes</th>
          <td>
            @if (!empty($data->changes))
              <pre class="bg-light p-2 rounded">{{ $data->changes }}</pre>
            @else
              <span>-</span>
            @endif
          </td>
        </tr>
        <tr>
          <th>URL Access</th>
          <td>{{ $data->url_access ?? '-' }}</td>
        </tr>
        <tr>
          <th>IP Address</th>
          <td>{{ $data->ip_address ?? '-' }}</td>
        </tr>
        <tr>
          <th>User Agent</th>
          <td><small>{{ $data->user_agent ?? '-' }}</small></td>
        </tr>
      </table>

      <div class="mt-3 text-center">
        <a href="{{ route('log.index') }}" class="btn btn-secondary">
          <i class="fa fa-arrow-left me-1"></i> Kembali
        </a>
      </div>
    </div>
  </div>
  <!-- END row -->
@endsection
