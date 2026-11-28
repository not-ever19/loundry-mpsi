@extends('layouts.app')

@section('title', 'Ubah Pengguna — cuci.in')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-4">Ubah Pengguna</h1>
                @include('users._form', ['user' => $user, 'roles' => $roles])
            </div>
        </div>
    </div>
</div>
@endsection
