@extends('layouts.app')
@section('content')
<div class="container">
    <h2>nieuw festival</h2>
    <form action="{{ route('festivals.store') }}" method="POST">
        @csrf
        <div>
            <label>naam</label>
            <input type="text" name="name" required>
        </div>
        <div>
            <label>start datum</label>
            <input type="date" name="start_date">
        </div>
        <div>
            <label>eind datum</label>
            <input type="date" name="end_date">
        </div>
        <div>
            <label>ticketprijs</label>
            <input type="text" name="ticket_price">
        </div>
        <div>
            <label>locatie</label>
            <select name="location_id" required>
                <option value="">selecteer locatie</option>
                <option value="">test</option>
                @foreach($locations as $location)
                    <option value="{{ $location->id }}">{{ $location->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit">opslaan</button>
    </form>
    <a href="{{ route('festivals.index') }}">terug naar festivals</a>
</div>
@endsection
