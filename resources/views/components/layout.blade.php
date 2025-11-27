<html>
<head>
    <title>{{ $title ?? 'Example Website' }}</title>
    <link rel="stylesheet" href= "{{ asset(path: '/css/app.css') }}">
</head>

<body>
    <nav>
        <h3>Hello world</h3>
        <hr>
    </nav>
    {{ $slot }}
    <footer>
        <hr />
        @2025
    </footer>
</body>

</html>