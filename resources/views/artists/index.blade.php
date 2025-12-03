@extends('layouts.app')
@section('content')
<div class="container">
    <h2>artiesten</h2>
    <a href="{{ route('artists.create') }}">nieuwe artiest</a>
    <table>
        <thead>
            <tr>
                <th>naam</th>
                <th>genre</th>
                <th>acties</th>
            </tr>
        </thead>
        <tbody>
        @foreach($artists as $artist)
            <tr>
                <td>{{ $artist->name }}</td>
                <td>{{ $artist->genre }}</td>
                <td>
                    <a href="{{ route('artists.edit', $artist) }}">bewerken</a>
                    <form action="{{ route('artists.destroy', $artist) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('vrwijderen?')">verwijderen</button>
                    </form>
                    <a href="{{ route('artists.show', $artist) }}">bekijk</a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
