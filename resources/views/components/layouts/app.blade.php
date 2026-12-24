<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Training Institute' }}</title>
    <style>{!! file_exists(resource_path('css/app.css')) ? file_get_contents(resource_path('css/app.css')) : '' !!}</style>
</head>
<body>
    <x-navbar />
    <main>
        <x-alert />
        {{ $slot }}
    </main>
    <x-footer />
    @stack('scripts')
</body>
</html>
