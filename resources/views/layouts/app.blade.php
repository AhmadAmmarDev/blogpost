<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>
        @stack('head')

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" nonce="{{ csp_nonce() }}" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style nonce="{{ csp_nonce() }}">
            :root {
                --brand-main: {{ $brand['main_color'] }};
                --brand-accent: {{ $brand['accent_color'] }};
            }
            .text-indigo-600 { color: var(--brand-main) !important; }
            .bg-indigo-600 { background-color: var(--brand-main) !important; }
            .hover\:text-indigo-700:hover { color: var(--brand-main) !important; opacity: 0.9; }
            .hover\:bg-indigo-700:hover { background-color: var(--brand-main) !important; opacity: 0.9; }
            .focus\:ring-indigo-500:focus { --tw-ring-color: var(--brand-main) !important; }
            .border-indigo-500 { border-color: var(--brand-main) !important; }
            
            /* Custom Brand Overrides */
            .btn-primary { background-color: var(--brand-main); }
            .link-brand { color: var(--brand-main); }
            .accent-highlight { color: var(--brand-accent); }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Flash Messages -->
            @if (session('success'))
                <div class="max-w-7xl mx-auto mt-6 px-4 sm:px-6 lg:px-8">
                    <div class="bg-emerald-500 text-white p-4 rounded-xl shadow-lg shadow-emerald-200 animate-fade-in flex items-center justify-between">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span class="font-bold">{{ session('success') }}</span>
                        </div>
                        <button onclick="this.parentElement.remove()" class="text-emerald-200 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                </div>
            @endif

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
