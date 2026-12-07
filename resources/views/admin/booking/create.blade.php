@extends('layouts.admin')

@section('title', 'Tambah Booking')

@section('content')
<div class="card border-0 shadow-sm rounded-4 mx-auto" style="max-width: 720px">
    <div class="card-body p-4 p-md-5">
        <h4 class="fw-bold mb-4">Tambah Booking</h4>
        <form action="{{ route('admin.booking.store') }}" method="POST">
            @csrf
            @include('admin.booking._form')
        </form>
    </div>
</div>
@endsection
