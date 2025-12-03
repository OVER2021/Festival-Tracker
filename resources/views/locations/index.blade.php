@extends('layouts.app')
@section('content')
<div class="container">
    <h2>locaties</h2>
    <a href="{{ route('locations.create') }}">nieuwe locatie</a>
    <table>
        <thead>
            <tr>
                <th>naam</th>
                <th>stad</th>
                <th>land</th>
                <th>acties</th>
            </tr>
        </thead>
        <tbody>
        @foreach($locations as $location)
            <tr>
                <td>{{ $location->name }}</td>
                <td>{{ $location->city }}</td>
                <td>{{ $location->country }}</td>
                <td>
                    <a href="{{ route('locations.edit', $location) }}">bewerken</a>
                    <form action="{{ route('locations.destroy', $location) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('vrwijderen?')">verwijderen</button>
                    </form>
                    <a href="{{ route('locations.show', $location) }}">bekijk</a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
