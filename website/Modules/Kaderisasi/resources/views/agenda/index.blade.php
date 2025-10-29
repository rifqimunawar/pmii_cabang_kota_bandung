@extends('settings::layouts.master')
@php
    use App\Helpers\Fungsi;
    use app\Helpers\GetSettings;
    use Carbon\Carbon;
    $now = Carbon::now();
@endphp
@section('breadcrumb')
    <a href="" class="text-blue-600 no-underline">Master</a>
    <span>/</span>
    <span>Jenjang</span>
@endsection

@section('content-module')
    <!-- BEGIN row -->
    <div class="row card rounded">
        <div class="mb-3 text-center card-header">
            <h4>{{ $title ?? '-' }}</h4>
        </div>
        <script type="text/template" id="customAddButtonTemplate">
      <a href="{{ route('agenda.create') }}" class="btn btn-sm btn-primary mr-3"> <i class="fa fa-plus" style="font-size: 14px; color: white;"></i> Tambah</a>
    </script>
        <table id="datatableDefault" class="table text-nowrap w-100">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Agenda</th>
                    <th>Waktu</th>
                    <th>Status</th>
                    <th class="text-center">#</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->title ?? '-' }}</td>
                        <td>{{ Fungsi::format_tgl_jam_menit($item->dateTime ?? '') }}</td>
                        <td>
                            @if ($item->status_terlaksana === 'Belum Terlaksana')
                                <span class="btn btn-danger btn-sm">{{ $item->status_terlaksana }}</span>
                            @else
                                <a href="{{ route('agenda.show', $item->uuid ?? '') }}" target="_blank"><span
                                        class="btn btn-success btn-sm"><i class="fa fa-eye"
                                            style="font-size: 16px; margin-right:10px; color: white;"></i>{{ $item->status_terlaksana }}</span></a>
                            @endif
                        </td>
                        <td class="text-center">

                            @if (Carbon::parse($item->dateTime)->lessThanOrEqualTo($now))
                                {{-- Kegiatan sudah lewat, bisa update --}}
                                <a href="{{ route('agenda.update', $item->uuid) }}" style="text-decoration: none;">
                                    <span class="btn btn-secondary btn-sm">
                                        <i class="fa fa-sync-alt"
                                            style="font-size: 16px; margin-right:5px; color: orange;"></i>
                                        Update Status
                                    </span>
                                </a>
                            @else
                                {{-- Masih belum lewat, disable tombol --}}
                                <span class="btn btn-secondary btn-sm disabled"
                                    title="Belum bisa update, kegiatan belum selesai">
                                    <i class="fa fa-clock" style="font-size: 16px; margin-right:5px; color: gray;"></i>
                                    Belum Selesai
                                </span>
                            @endif

                            <a href="{{ route('agenda.edit', $item->uuid) }}" style="text-decoration: none;">
                                <i class="fa fa-pencil-square" style="font-size: 16px; margin-right:5px; color: blue;"></i>
                            </a>
                            <a href="{{ route('agenda.destroy', $item->id) }}" data-confirm-delete="true"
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
@endsection
