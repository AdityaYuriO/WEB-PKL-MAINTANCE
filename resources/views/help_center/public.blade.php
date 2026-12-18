<!DOCTYPE html>
<html lang="id" class="light-style">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>Pusat Bantuan | Tata Riksa K-ONE</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/help-center-student.css') }}?v={{ filemtime(public_path('css/help-center-student.css')) }}" />
    <style>
        html, body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }
    </style>
</head>
<body class="hc-public-fullscreen">
    @include('siswa.help_center._shell')

    <script src="{{ asset('js/help-center-link-renderer.js') }}?v={{ filemtime(public_path('js/help-center-link-renderer.js')) }}"></script>
    <script src="{{ asset('js/help-center-media.js') }}?v={{ filemtime(public_path('js/help-center-media.js')) }}"></script>
    <script src="{{ asset('js/help-center-student.js') }}?v={{ filemtime(public_path('js/help-center-student.js')) }}"></script>
</body>
</html>
