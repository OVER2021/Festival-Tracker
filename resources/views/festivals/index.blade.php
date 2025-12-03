@extends('layouts.app')
@section('content')
<div class="container">
    <h2>festivals</h2>
    <a href="{{ route('festivals.create') }}">nieuw festival</a>
    <table>
        <thead>
            <tr>
                <th>naam</th>
                <th>datums</th>
                <th>locatie</th>
                <th>acties</th>
            </tr>
        </thead>
        <tbody>
        @foreach($festivals as $festival)
            <tr>
                <td><a href="{{ route('festivals.show', $festival) }}">{{ $festival->name }}</a></td>
                <td>{{ $festival->start_date }} - {{ $festival->end_date }}</td>
                <td>{{ $festival->location->name ?? '-' }}</td>
                <td>
                    <a href="{{ route('festivals.edit', $festival) }}">bewerken</a>
                    <form action="{{ route('festivals.destroy', $festival) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('verwijderen?')">verwijderen</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
