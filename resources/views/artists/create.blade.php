@extends('layouts.app')
@section('content')
<div class="container">
    <h2>nieuwe artiest</h2>
    <form action="{{ route('artists.store') }}" method="POST">
        @csrf
        <div>
            <label>naam</label>
            <input type="text" name="name" required>
        </div>
        <div>
            <label>genre</label>
            <input type="text" name="genre">
        </div>
        <button type="submit">opslaan</button>
    </form>
</div>
@endsection
