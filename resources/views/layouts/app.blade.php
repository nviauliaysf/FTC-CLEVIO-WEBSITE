<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Festival Technopreneur Clevio 2026">
    <title>{{ $title ?? 'FTC Clevio 2026' }}</title>
    <link rel="icon" type="image/webp" href="{{ asset('favicon.webp') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @yield('content')
    @stack('scripts')
</body>
</html>
