@extends('layouts.app')
@section('content')
<div class="container">
    <h2>bewerk festival</h2>
    <form action="{{ route('festivals.update', $festival) }}" method="POST">
        @csrf @method('PUT')
        <div>
            <label>naam</label>
            <input type="text" name="name" value="{{ $festival->name }}" required>
        </div>
        <div>
            <label>start datum</label>
            <input type="date" name="start_date" value="{{ $festival->start_date }}">
        </div>
        <div>
            <label>eind datum</label>
            <input type="date" name="end_date" value="{{ $festival->end_date }}">
        </div>
        <div>
            <label>ticketprijs</label>
            <input type="text" name="ticket_price" value="{{ $festival->ticket_price }}">
        </div>
        <div>
            <label>locatie</label>
            <select name="location_id" required>
                @foreach($locations as $location)
                    <option value="{{ $location->id }}" {{ $festival->location_id == $location->id ? 'selected' : '' }}>{{ $location->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit">bijwerken</button>
    </form>
</div>
@endsection
