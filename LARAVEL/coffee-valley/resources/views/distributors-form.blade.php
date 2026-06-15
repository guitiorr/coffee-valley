@extends('layouts.app')

@section('content')
<div style="font-family: serif; margin: 20px;">
    <h2>{{ isset($distributor) ? 'Edit Distributor' : 'Add Distributor' }}</h2>

    <form action="{{ isset($distributor) ? route('distributors.update', $distributor->id) : route('distributors.store') }}" method="POST">
        @csrf

        @if(isset($distributor))
            @method('PUT')
        @endif

        <div style="margin-bottom: 10px;">
            <label style="display: inline-block; width: 120px;">Distributor Name:</label>
            <input type="text" name="name" value="{{ old('name', $distributor->name ?? '') }}" required>
            @error('name') <span style="color: red; margin-left: 10px;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 10px;">
            <label style="display: inline-block; width: 120px;">City:</label>
            <input type="text" name="city" value="{{ old('city', $distributor->city ?? '') }}">
        </div>

        <div style="margin-bottom: 10px;">
            <label style="display: inline-block; width: 120px;">State/Region:</label>
            <input type="text" name="state" value="{{ old('state', $distributor->state ?? '') }}">
        </div>

        <div style="margin-bottom: 10px;">
            <label style="display: inline-block; width: 120px;">Country:</label>
            <input type="text" name="country" value="{{ old('country', $distributor->country ?? '') }}">
        </div>

        <div style="margin-bottom: 10px;">
            <label style="display: inline-block; width: 120px;">Phone:</label>
            <input type="text" name="phone" value="{{ old('phone', $distributor->phone ?? '') }}">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: inline-block; width: 120px;">Email:</label>
            <input type="email" name="email" value="{{ old('email', $distributor->email ?? '') }}">
        </div>

        <button type="submit">{{ isset($distributor) ? 'Update' : 'Add Distributor' }}</button>
        <a href="{{ route('distributors') }}" style="margin-left: 10px; color: #666; text-decoration: none;">Cancel</a>
    </form>
</div>
@endsection
