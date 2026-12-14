@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }} | Training Institute</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-900 min-h-screen flex flex-col antialiased">

    <x-navbar />

    <main class="flex-1 w-full max-w-7xl mx-auto
                 px-4 py-6 sm:px-6 md:py-8 lg:px-8">

        @unless (request()->routeIs('home', 'login', 'register'))
            <!-- Navigation Buttons -->
            <div class="flex flex-wrap items-center gap-3 mb-6">

                <button type="button"
                    onclick="window.history.back(); return false;"
                    class="inline-flex items-center gap-2 bg-white
                           border border-gray-300 text-gray-700
                           px-4 py-2 rounded-lg shadow-sm
                           font-medium text-sm hover:bg-gray-100
                           transition duration-200 cursor-pointer">

                    <span>&larr;</span>
                    Back

                </button>

                <a href="{{ route('home') }}"
                    class="inline-flex items-center bg-white border border-gray-300
                           text-gray-700 px-4 py-2 rounded-lg
                           shadow-sm font-medium text-sm
                           hover:bg-gray-100 transition duration-200">

                    Home

                </a>

            </div>
        @endunless

        <!-- Alert Messages -->
        <x-alert />

        <!-- Main Page Content -->
        <div class="w-full">
            {{ $slot }}
        </div>

    </main>

    <x-footer />

</body>

</html>