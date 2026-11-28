@extends('layouts.app')

@section('title', 'Tambah Layanan — cuci.in')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-4">Tambah Layanan</h1>
                @include('services._form', ['service' => null])
            </div>
        </div>
    </div>
</div>
@endsection
