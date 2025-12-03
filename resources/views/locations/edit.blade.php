@extends('layouts.app')
@section('content')
<div class="container">
    <h2>bewerk locatie</h2>
    <form action="{{ route('locations.update', $location) }}" method="POST">
        @csrf @method('PUT')
        <div>
            <label>naam</label>
            <input type="text" name="name" value="{{ $location->name }}" required>
        </div>
        <div>
            <label>adres</label>
            <input type="text" name="address" value="{{ $location->address }}">
        </div>
        <div>
            <label>stad</label>
            <input type="text" name="city" value="{{ $location->city }}">
        </div>
        <div>
            <label>land</label>
            <input type="text" name="country" value="{{ $location->country }}">
        </div>
        <button type="submit">bijwerken</button>
    </form>
    <a href="{{ route('locations.index') }}">terug naar locaties</a>
</div>
@endsection
