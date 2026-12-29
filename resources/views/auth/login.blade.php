<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="{{ $appSettings['color_primary'] }}">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="{{ $appSettings['gym_name'] }}">

    <title>Masuk — {{ $appSettings['gym_name'] }}</title>
    <link rel="icon" href="{{ $appSettings['logo_url'] }}">
    <link rel="apple-touch-icon" href="{{ $appSettings['logo_url'] }}">
    @if (!str_starts_with($appSettings['logo_url'], 'data:image/'))
        <link rel="preload" as="image" href="{{ $appSettings['logo_url'] }}" fetchpriority="high">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        alabaster: '#F8F7FA',
                        pine: {
                            DEFAULT: '{{ $appSettings['color_primary'] }}',
                            dark: '{{ $appSettings['color_primary_dark'] }}',
                            light: '{{ $appSettings['color_primary_light'] }}',
                        },
                        terracotta: {
                            DEFAULT: '{{ $appSettings['color_accent'] }}',
                            light: '{{ $appSettings['color_accent_light'] }}',
                        },
                        ink: '#171521',
                        stoneborder: '#E6E3EC',
                    },
                    fontFamily: {
                        display: ['"IBM Plex Sans"', 'sans-serif'],
                        sans: ['"IBM Plex Sans"', 'sans-serif'],
                        mono: ['"IBM Plex Sans"', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        html {
            -webkit-text-size-adjust: 100%;
            -webkit-tap-highlight-color: transparent;
        }
        @media (max-width: 767px) {
            input, select, textarea {
                font-size: 16px !important;
            }
        }
        .bg-login-abstract {
            background-color: #F8F7FA;
            background-image:
                radial-gradient(circle at 15% 20%, {{ $appSettings['color_primary'] }}14 0%, transparent 40%),
                radial-gradient(circle at 85% 80%, {{ $appSettings['color_accent'] }}1C 0%, transparent 42%),
                radial-gradient({{ $appSettings['color_primary'] }}0F 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 24px 24px;
        }
    </style>
</head>
<body class="{{ ($appSettings['use_abstract_bg'] ?? '1') === '1' ? 'bg-login-abstract' : 'bg-alabaster' }} text-ink font-sans min-h-[100dvh] flex items-center justify-center p-4 relative overflow-x-hidden">

@if (($appSettings['use_abstract_bg'] ?? '1') === '1')
    <div class="pointer-events-none fixed -top-24 -right-24 w-96 h-96 rounded-full border border-pine/10"></div>
    <div class="pointer-events-none fixed -bottom-32 -left-24 w-[28rem] h-[28rem] rounded-full border border-terracotta/15"></div>
@endif

<div class="relative w-full max-w-md bg-white border border-stoneborder rounded-2xl overflow-hidden shadow-sm">
    {{-- Garis Gradien Tipis Warna Tema --}}
    <div class="h-1.5 w-full" style="background: linear-gradient(to right, {{ $appSettings['color_primary'] }}, {{ $appSettings['color_secondary'] }}, {{ $appSettings['color_accent'] }});"></div>

    <div class="p-6 sm:p-8">
        <div class="mb-7 flex items-center gap-4">
            <img src="{{ $appSettings['logo_url'] }}" alt="" width="56" height="56" decoding="sync" fetchpriority="high"
                 style="width: 56px; height: 56px; object-fit: contain;"
                 class="w-14 h-14 rounded-2xl object-contain bg-white border border-stoneborder p-1 shrink-0">
            <div class="min-w-0">
                <h1 class="font-display font-bold text-xl sm:text-2xl text-pine leading-tight truncate">{{ $appSettings['gym_name'] }}</h1>
                <p class="text-xs text-neutral-500 mt-0.5">{{ $appSettings['gym_subtitle'] ?: 'Sistem Informasi Manajemen Gym' }}</p>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-5 px-4 py-3 rounded-lg bg-pine-light text-pine text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 px-4 py-3 rounded-lg bg-terracotta-light border border-terracotta/30 text-terracotta text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}" class="space-y-4">
            @csrf
            <div>
                <label for="username" class="block text-sm font-medium text-neutral-700 mb-1.5">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" required autofocus autocomplete="username" autocapitalize="none"
                       placeholder="Masukkan username"
                       class="w-full px-3.5 py-2.5 rounded-lg border border-stoneborder bg-alabaster/50 text-sm focus:outline-none focus:border-pine focus:bg-white transition">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-neutral-700 mb-1.5">Password</label>
                <input type="password" id="password" name="password" required autocomplete="current-password"
                       placeholder="Masukkan password"
                       class="w-full px-3.5 py-2.5 rounded-lg border border-stoneborder bg-alabaster/50 text-sm focus:outline-none focus:border-pine focus:bg-white transition">
            </div>

            <button type="submit"
                    class="w-full mt-2 py-3 px-4 rounded-lg bg-pine hover:bg-pine-dark text-white font-medium text-sm transition">
                Masuk ke Sistem
            </button>
        </form>

        <p class="text-center text-xs text-neutral-400 mt-8">
            © {{ date('Y') }} {{ $appSettings['gym_name'] }}
        </p>
    </div>
</div>

</body>
</html>
