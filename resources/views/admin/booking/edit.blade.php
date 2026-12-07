@extends('layouts.admin')

@section('title', 'Edit Booking')

@section('content')
<div class="card border-0 shadow-sm rounded-4 mx-auto" style="max-width: 720px">
    <div class="card-body p-4 p-md-5">
        <h4 class="fw-bold mb-4">Edit Booking</h4>
        <form action="{{ route('admin.booking.update', $booking) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.booking._form')
        </form>
    </div>
</div>
@endsection
