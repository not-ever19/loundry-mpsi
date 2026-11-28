@extends('layouts.app')

@section('title', $user->name.' — cuci.in')

@section('content')
<div class="card shadow-sm">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
            <div>
                <h1 class="h4 mb-1">{{ $user->name }}</h1>
                <span class="badge bg-secondary">{{ $user->role->label() }}</span>
            </div>
            <a href="{{ route('users.edit', $user) }}" class="btn btn-outline-secondary">Ubah</a>
        </div>

        <dl class="row mt-4 mb-0">
            <dt class="col-sm-3">Email</dt>
            <dd class="col-sm-9">{{ $user->email }}</dd>
        </dl>
    </div>
</div>
@endsection
