@extends('layouts.admin')

@section('title', 'Edit Lapangan')

@section('content')
<div class="card border-0 shadow-sm rounded-4 mx-auto" style="max-width: 720px">
    <div class="card-body p-4 p-md-5">
        <h4 class="fw-bold mb-4">Edit Lapangan</h4>
        <form action="{{ route('admin.lapangan.update', $lapangan) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.lapangan._form')
        </form>
    </div>
</div>
@endsection
