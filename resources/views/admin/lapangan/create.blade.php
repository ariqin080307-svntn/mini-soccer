@extends('layouts.admin')

@section('title', 'Tambah Lapangan')

@section('content')
<div class="card border-0 shadow-sm rounded-4 mx-auto" style="max-width: 720px">
    <div class="card-body p-4 p-md-5">
        <h4 class="fw-bold mb-4">Tambah Lapangan</h4>
        <form action="{{ route('admin.lapangan.store') }}" method="POST">
            @csrf
            @include('admin.lapangan._form')
        </form>
    </div>
</div>
@endsection
