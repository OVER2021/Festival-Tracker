@extends('layouts.app')
@section('content')
<div class="container">
    <h2>{{ $festival->name }}</h2>
    <p>naam: {{ $festival->name }}</p>
    <p>start datum: {{ $festival->start_date }}</p>
    <p>eind datum: {{ $festival->end_date }}</p>
    <p>ticketprijs: {{ $festival->ticket_price }}</p>
    <p>locatie: {{ $festival->location->name ?? '-' }}</p>

    <h3>artiesten</h3>
    <ul>
        @foreach($festival->artists as $artist)
            <li>{{ $artist->name }} ({{ $artist->genre }})</li>
        @endforeach
    </ul>

</div>
@endsection
