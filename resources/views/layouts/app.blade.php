<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>TicketTracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<nav class="mb-4">
    <a href="{{ route('festivals.index') }}" class="me-3">Festivals</a>
    <a href="{{ route('locations.index') }}" class="me-3">Locations</a>
    <a href="{{ route('artists.index') }}">Artists</a>
</nav>
<div class="container">
    @yield('content')
</div>
</body>
</html>
