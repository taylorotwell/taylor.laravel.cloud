<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Taylor Otwell</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-white font-mono text-black">
<main class="max-w-2xl p-4 text-sm sm:p-6">
    <h1 class="text-2xl font-bold tracking-tight">Taylor Otwell</h1>
    <p class="mt-1">Creator of Laravel</p>

    <h2 class="mt-10 text-lg font-bold">Now</h2>
    <p class="mt-4">I build <a class="underline" href="https://laravel.com" target="_blank" rel="noreferrer">Laravel</a>. Most of my days go to the framework and the ecosystem around it &mdash; the tools and services that decide whether a day of programming feels good or not.</p>
    <p class="mt-4">I stay close to the code, refining products and looking for simpler ways to solve familiar problems.</p>

    <h2 class="mt-10 text-lg font-bold">Investing</h2>
    <p class="mt-4">I invest in early companies, usually software, usually the kind I would want to use myself. So far, I've invested in <a class="underline" href="https://lovable.dev" target="_blank" rel="noreferrer">Lovable</a>, <a class="underline" href="https://supabase.com" target="_blank" rel="noreferrer">Supabase</a>, and a few others.</p>

    <h2 class="mt-10 text-lg font-bold">Other Apps</h2>
    <ul class="mt-4 list-disc space-y-2 pl-5">
        <li><a class="underline" href="https://tables.laravel.cloud" target="_blank" rel="noreferrer">Tables</a> &mdash; a minimal, native spreadsheet app for macOS.</li>
        <li><a class="underline" href="https://doppler.laravel.cloud" target="_blank" rel="noreferrer">Doppler</a> &mdash; a native Mac app for live NEXRAD radar.</li>
    </ul>

    <h2 class="mt-10 text-lg font-bold">Links</h2>
    <p class="mt-4">
        <a class="underline" href="https://laravel.com" target="_blank" rel="noreferrer">Laravel</a> /
        <a class="underline" href="https://x.com/taylorotwell" target="_blank" rel="noreferrer">X</a> /
        <a class="underline" href="https://github.com/taylorotwell" target="_blank" rel="noreferrer">GitHub</a>
    </p>
</main>
</body>
</html>
