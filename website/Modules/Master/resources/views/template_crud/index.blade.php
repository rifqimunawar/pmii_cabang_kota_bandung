@extends('settings::layouts.master')
@php
    use App\Helpers\Fungsi;
    use app\Helpers\GetSettings;
@endphp
@section('breadcrumb')
    <a href="" class="text-blue-600 no-underline">Master</a>
    <span>/</span>
    <span>Template CRUD</span>
@endsection

@section('content-module')
    <!-- BEGIN row -->
    <div class="row card rounded">
        <div class="mb-3 text-center card-header">
            <h4>{{ $title ?? '-' }}</h4>
        </div>
        <table id="datatableDefault" class="table text-nowrap w-100">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Title</th>
                    <th class="text-center">#</th>
                </tr>
            </thead>
        </table>

        <!-- template tombol tambah -->
        <div id="customAddButtonTemplate" style="display:none;">
            <a href="{{ route('template_crud.create') }}" class="btn btn-primary"><i class="fa fa-plus"
                    style="font-size: 14px; color: white; margin-right: 5px"></i>Tambah</a>
        </div>
    </div>
    <!-- END row -->
    @push('scripts')
        <script>
            $(function() {
                const addButton = $('#customAddButtonTemplate').html();

                initDataTable('#datatableDefault', '{{ route('template_crud.data') }}', [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'title',
                        name: 'title'
                    },
                    {
                        data: 'aksi',
                        name: 'aksi',
                        orderable: false,
                        searchable: false,
                        className: 'text-center'
                    }
                ], addButton);
            });
        </script>
    @endpush
@endsection
