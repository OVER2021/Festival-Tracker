@extends('layouts.app')
@section('content')
<div class="container">
    <h2>bewerk artiest</h2>
    <form action="{{ route('artists.update', $artist) }}" method="POST">
        @csrf @method('PUT')
        <div>
            <label>naam</label>
            <input type="text" name="name" value="{{ $artist->name }}" required>
        </div>
        <div>
            <label>genre</label>
            <input type="text" name="genre" value="{{ $artist->genre }}">
        </div>
        <button type="submit">bijwerken</button>
    </form>
</div>
@endsection
