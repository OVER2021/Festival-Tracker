@extends('layouts.app')
@section('content')
<div class="container">
    <h2>nieuwe locatie</h2>
    <form action="{{ route('locations.store') }}" method="POST">
        @csrf
        <div>
            <label>naam</label>
            <input type="text" name="name" required>
        </div>
        <div>
            <label>adres</label>
            <input type="text" name="address">
        </div>
        <div>
            <label>stad</label>
            <input type="text" name="city">
        </div>
        <div>
            <label>land</label>
            <input type="text" name="country">
        </div>
        <button type="submit">opslaan</button>
    </form>
    <a href="{{ route('locations.index') }}">terug locaties</a>
</div>
@endsection
