<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Politani Lembah Banua') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center p-6">
    <main class="max-w-lg w-full bg-surface border border-outline-variant rounded-xl shadow-sm p-8 text-center">
        <h1 class="font-display text-2xl font-bold text-primary">
            Politeknik Pertanian Negeri Lembah Banua
        </h1>
        <p class="mt-2 text-sm text-on-surface-variant">
            Environment Laravel 13 + Blade + Tailwind CSS + Alpine.js siap digunakan.
        </p>
    </main>
</body>
</html>
