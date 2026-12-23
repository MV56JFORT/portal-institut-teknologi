<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal Institut Teknologi') — ITAS 3</title>
    <meta name="description" content="@yield('meta_description', 'Portal resmi Institut Teknologi Alam Semesta 3 — informasi akademik, berita, program studi, fasilitas, dan repositori riset dosen.')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
    <div class="min-h-screen flex flex-col overflow-x-hidden">
        <x-navbar />
        <main class="flex-1">
            @yield('content')
        </main>
        <x-footer />
    </div>
    @stack('scripts')
</body>
</html>
