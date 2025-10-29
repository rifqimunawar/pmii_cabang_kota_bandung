@extends('settings::layouts.master')
@php
    use App\Helpers\Fungsi;
    use app\Helpers\GetSettings;
@endphp
@section('breadcrumb')
    <a href="" class="text-blue-600 no-underline">Master</a>
    <span>/</span>
    <span>Status Lembaga</span>
@endsection

@section('content-module')
    <!-- BEGIN row -->
    <div class="row justify-content-center">
        <div class="row col-md-6 card rounded">
            <div class="mb-3 text-center card-header rounded">
                <h4>{{ $title ?? '-' }}</h4>
            </div>

            <form action="{{ route('template_crud.store') }}" method="POST" enctype="multipart/form-data" class="card-body">
                @csrf

                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" autofocus name="title" id="title"
                        class="form-control @error('title') is-invalid @enderror"
                        value="{{ old('title', $data->title ?? '') }}" required placeholder="Title">
                    @error('title')
                        <div class="invalid-feedback text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="text-center">
                    <input type="hidden" name="id" value="{{ $data->id ?? '' }}">
                    <input type="hidden" name="uuid" value="{{ $data->uuid ?? '' }}">
                    <a href="{{ route('template_crud.index') }}" class="btn btn-sm btn-warning">Kembali</a>
                    <button type="submit" class="btn btn-sm btn-primary">Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- END row -->
    <script src="{{ asset('assets/js/form-helper.js') }}"></script>
    <script>
        $(function() {
            handleFormSubmitLoading('form');
        });
    </script>
@endsection
