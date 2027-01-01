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

    <title>@yield('title', 'Dashboard') — {{ $appSettings['gym_name'] }}</title>
    <link rel="icon" href="{{ $appSettings['logo_url'] }}">
    <link rel="apple-touch-icon" href="{{ $appSettings['logo_url'] }}">
    @if (!str_starts_with($appSettings['logo_url'], 'data:image/'))
        <link rel="preload" as="image" href="{{ $appSettings['logo_url'] }}" fetchpriority="high">
    @endif

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    {{-- Tailwind CSS CDN + Palet Warna Dinamis dari Pengaturan Admin --}}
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
                        mutedgold: {
                            DEFAULT: '{{ $appSettings['color_secondary'] }}',
                            light: '{{ $appSettings['color_secondary_light'] }}',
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

    {{-- Alpine.js & Lucide Icons --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    {{-- Flatpickr Kalender & Month Picker (Bahasa Indonesia, Anti Ketik Manual) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/style.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>

    <style>
        .tabular-nums, .font-mono { font-variant-numeric: tabular-nums; }
        [x-cloak] { display: none !important; }
        @media (max-width: 1023.98px) {
            #jbg-sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                width: 16rem;
                z-index: 40;
                transform: translateX(-100%);
                pointer-events: none;
            }
            #jbg-sidebar.is-open {
                transform: translateX(0);
                pointer-events: auto;
            }
        }
        html {
            -webkit-text-size-adjust: 100%;
            -webkit-tap-highlight-color: transparent;
        }
        body {
            overscroll-behavior-y: none;
        }
        .overflow-x-auto {
            -webkit-overflow-scrolling: touch;
        }
        .pb-safe {
            padding-bottom: env(safe-area-inset-bottom, 0px);
        }
        /* Mencegah auto-zoom paksa di Safari iOS saat mengetuk input/select */
        @media (max-width: 767px) {
            input, select, textarea {
                font-size: 16px !important;
            }
        }
        .bg-editorial-abstract {
            background-color: #F8F7FA;
            background-image:
                radial-gradient(circle at 92% 6%, {{ $appSettings['color_accent'] }}14 0%, transparent 32%),
                radial-gradient(circle at 12% 94%, {{ $appSettings['color_primary'] }}10 0%, transparent 36%),
                radial-gradient({{ $appSettings['color_primary'] }}0E 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 24px 24px;
        }
        /* Gaya Kalender Flatpickr selaras warna tema Jambi Bugar Gym */
        .jbg-date-picker {
            cursor: pointer !important;
            padding-right: 2.35rem !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Crect width='18' height='18' x='3' y='4' rx='2' ry='2'/%3E%3Cline x1='16' x2='16' y1='2' y2='6'/%3E%3Cline x1='8' x2='8' y1='2' y2='6'/%3E%3Cline x1='3' x2='21' y1='10' y2='10'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.7rem center;
            background-size: 1rem 1rem;
        }
        .flatpickr-calendar {
            font-family: "IBM Plex Sans", sans-serif !important;
            border: 1px solid #E6E3EC !important;
            border-radius: 0.85rem !important;
            box-shadow: 0 12px 30px -8px rgba(23, 21, 33, 0.14) !important;
        }
        .flatpickr-day.selected,
        .flatpickr-day.selected:hover,
        .flatpickr-monthSelect-month.selected,
        .flatpickr-monthSelect-month.selected:hover {
            background: {{ $appSettings['color_primary'] }} !important;
            border-color: {{ $appSettings['color_primary'] }} !important;
            color: #ffffff !important;
        }
        .flatpickr-day.today {
            border-color: {{ $appSettings['color_accent'] }} !important;
        }
        .flatpickr-day:hover,
        .flatpickr-monthSelect-month:hover {
            background: {{ $appSettings['color_primary_light'] }} !important;
            border-color: {{ $appSettings['color_primary_light'] }} !important;
            color: {{ $appSettings['color_primary'] }} !important;
        }
    </style>
    @stack('head')
</head>
<body class="{{ ($appSettings['use_abstract_bg'] ?? '1') === '1' ? 'bg-editorial-abstract' : 'bg-alabaster' }} text-ink font-sans antialiased" x-data="{ sidebarOpen: false }">

<div class="min-h-[100dvh] flex">
    {{-- Overlay Mobile --}}
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
         class="fixed inset-0 bg-ink/40 backdrop-blur-[1px] z-30 lg:hidden"></div>

    {{-- Sidebar --}}
    <aside id="jbg-sidebar"
           :class="{ 'is-open': sidebarOpen }"
           class="fixed lg:static inset-y-0 left-0 z-40 w-64 bg-white/95 backdrop-blur-sm border-r border-stoneborder flex flex-col transition-transform duration-200 lg:translate-x-0 pb-safe">

        {{-- Garis Aksen Tipis Warna Tema --}}
        <div class="h-1 w-full shrink-0" style="background: linear-gradient(to right, {{ $appSettings['color_primary'] }}, {{ $appSettings['color_secondary'] }}, {{ $appSettings['color_accent'] }});"></div>

        {{-- Brand Header dengan Logo --}}
        <div class="h-16 px-5 flex items-center justify-between border-b border-stoneborder shrink-0">
            <div class="flex items-center gap-3 min-w-0">
                <img src="{{ $appSettings['logo_url'] }}" alt="" width="40" height="40" decoding="sync" fetchpriority="high"
                     style="width: 40px; height: 40px; object-fit: contain;"
                     class="w-10 h-10 rounded-xl object-contain bg-white border border-stoneborder p-0.5 shrink-0">
                <div class="min-w-0">
                    <p class="font-display font-bold text-sm leading-tight text-pine truncate">{{ $appSettings['gym_name'] }}</p>
                    @if (!empty($appSettings['gym_subtitle']))
                        <p class="text-[11px] text-neutral-500 truncate">{{ $appSettings['gym_subtitle'] }}</p>
                    @endif
                </div>
            </div>
            <button @click="sidebarOpen = false" aria-label="Tutup menu" class="lg:hidden p-1.5 rounded-lg text-neutral-500 hover:text-ink hover:bg-alabaster">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        {{-- Navigasi --}}
        <nav class="flex-1 overflow-y-auto px-3 py-5 space-y-1 text-sm">
            <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-neutral-400">Menu Utama</p>

            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('dashboard') ? 'bg-pine text-white shadow-sm' : 'text-neutral-600 hover:bg-alabaster hover:text-ink' }}">
                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                Dashboard
            </a>

            <a href="{{ route('members.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('members.*') ? 'bg-pine text-white shadow-sm' : 'text-neutral-600 hover:bg-alabaster hover:text-ink' }}">
                <i data-lucide="users" class="w-4 h-4"></i>
                Data Anggota
            </a>

            <a href="{{ route('payments.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('payments.*') ? 'bg-pine text-white shadow-sm' : 'text-neutral-600 hover:bg-alabaster hover:text-ink' }}">
                <i data-lucide="wallet" class="w-4 h-4"></i>
                Pembayaran
            </a>

            <a href="{{ route('attendances.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('attendances.*') ? 'bg-pine text-white shadow-sm' : 'text-neutral-600 hover:bg-alabaster hover:text-ink' }}">
                <i data-lucide="clipboard-check" class="w-4 h-4"></i>
                Absensi Harian
            </a>

            @if (auth()->user()->role === 'admin')
                <div class="pt-4 mt-4 border-t border-stoneborder">
                    <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-neutral-400">Administrasi</p>
                    <a href="{{ route('settings.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('settings.*') ? 'bg-pine text-white shadow-sm' : 'text-neutral-600 hover:bg-alabaster hover:text-ink' }}">
                        <i data-lucide="sliders-horizontal" class="w-4 h-4"></i>
                        Pengaturan Sistem
                    </a>
                </div>
            @endif
        </nav>

        {{-- Info Akun & Logout --}}
        <div class="p-4 border-t border-stoneborder bg-alabaster/70 shrink-0">
            <div class="flex items-center justify-between gap-2 mb-3">
                <div class="min-w-0">
                    <p class="text-sm font-semibold truncate">{{ auth()->user()->name }}</p>
                    <span class="inline-block mt-0.5 text-[11px] font-medium px-2 py-0.5 rounded-full {{ auth()->user()->role === 'admin' ? 'bg-pine-light text-pine' : 'bg-mutedgold-light text-mutedgold' }}">
                        {{ ucfirst(auth()->user()->role) }}
                    </span>
                </div>
            </div>
            <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-password-modal'))" title="Ubah Password" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition cursor-pointer"><svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z"/></svg><span>Ubah Password</span></button>
<form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full flex items-center justify-center gap-2 px-3 py-2.5 text-xs font-medium text-neutral-600 bg-white border border-stoneborder rounded-lg hover:border-terracotta hover:text-terracotta transition">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                    Keluar Sistem
                </button>
            </form>
        </div>
    </aside>

    {{-- Konten Utama --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Topbar Sticky di Mobile --}}
        <header class="sticky top-0 z-20 h-14 sm:h-16 bg-white/90 backdrop-blur-md border-b border-stoneborder px-3 sm:px-4 lg:px-8 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                <button @click="sidebarOpen = true" aria-label="Buka menu" class="lg:hidden p-2 rounded-lg border border-stoneborder text-neutral-600 active:bg-alabaster shrink-0">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <h1 class="font-display font-bold text-base sm:text-lg text-ink truncate">@yield('heading', 'Dashboard')</h1>
            </div>
            <div class="text-[11px] sm:text-xs text-neutral-500 font-mono shrink-0">
                <span class="hidden sm:inline">{{ now()->translatedFormat('l, d F Y') }}</span>
                <span class="sm:hidden">{{ now()->translatedFormat('d M Y') }}</span>
            </div>
        </header>

        {{-- Flash Messages & Konten (extra bottom padding di HP untuk Bottom Nav) --}}
        <main class="flex-1 p-3.5 sm:p-4 lg:p-8 pb-24 lg:pb-8 max-w-7xl w-full mx-auto min-w-0">
            @if (session('success'))
                <div class="mb-5 px-4 py-3 rounded-lg bg-pine-light border border-pine/20 text-pine text-sm flex items-center gap-2.5">
                    <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('warning'))
                <div class="mb-5 px-4 py-3 rounded-lg bg-mutedgold-light border border-mutedgold/30 text-mutedgold text-sm flex items-center gap-2.5">
                    <i data-lucide="alert-triangle" class="w-4 h-4 shrink-0"></i>
                    <span>{{ session('warning') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 px-4 py-3 rounded-lg bg-terracotta-light border border-terracotta/30 text-terracotta text-sm flex items-center gap-2.5">
                    <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

{{-- Bottom Navigation Bar Khusus Ponsel (Android & iOS) --}}
<nav class="lg:hidden fixed bottom-0 inset-x-0 z-20 bg-white/95 backdrop-blur-md border-t border-stoneborder pb-safe">
    <div class="grid {{ auth()->user()->role === 'admin' ? 'grid-cols-5' : 'grid-cols-4' }} h-16">
        <a href="{{ route('dashboard') }}"
           class="flex flex-col items-center justify-center gap-1 text-[10px] font-medium transition {{ request()->routeIs('dashboard') ? 'text-pine font-semibold' : 'text-neutral-500' }}">
            <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
            <span>Beranda</span>
        </a>
        <a href="{{ route('members.index') }}"
           class="flex flex-col items-center justify-center gap-1 text-[10px] font-medium transition {{ request()->routeIs('members.*') ? 'text-pine font-semibold' : 'text-neutral-500' }}">
            <i data-lucide="users" class="w-5 h-5"></i>
            <span>Anggota</span>
        </a>
        <a href="{{ route('payments.index') }}"
           class="flex flex-col items-center justify-center gap-1 text-[10px] font-medium transition {{ request()->routeIs('payments.*') ? 'text-pine font-semibold' : 'text-neutral-500' }}">
            <i data-lucide="wallet" class="w-5 h-5"></i>
            <span>Bayar</span>
        </a>
        <a href="{{ route('attendances.index') }}"
           class="flex flex-col items-center justify-center gap-1 text-[10px] font-medium transition {{ request()->routeIs('attendances.*') ? 'text-pine font-semibold' : 'text-neutral-500' }}">
            <i data-lucide="clipboard-check" class="w-5 h-5"></i>
            <span>Absen</span>
        </a>
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('settings.index') }}"
               class="flex flex-col items-center justify-center gap-1 text-[10px] font-medium transition {{ request()->routeIs('settings.*') ? 'text-pine font-semibold' : 'text-neutral-500' }}">
                <i data-lucide="sliders-horizontal" class="w-5 h-5"></i>
                <span>Atur</span>
            </a>
        @endif
    </div>
</nav>

<script>
    lucide.createIcons();

    // Ubah semua input tanggal & bulan menjadi popup kalender (tanpa ketik manual)
    (function initJbgCalendars() {
        if (typeof flatpickr === 'undefined') return;

        const trackedInputs = [];

        function setupCalendars() {
            document.querySelectorAll('input[type="month"]:not([data-fp-ready]), input[type="date"]:not([data-fp-ready])').forEach(function (el) {
                const mode = el.getAttribute('type'); // 'month' atau 'date'
                const initialVal = el.value || '';
                el.setAttribute('data-fp-ready', mode);
                el.type = 'text';
                el.readOnly = true;

                const baseConfig = {
                    locale: 'id',
                    allowInput: false,
                    disableMobile: true,
                    altInput: true,
                    altInputClass: el.className + ' jbg-date-picker',
                    defaultDate: initialVal || null,
                    onChange: function (selectedDates, dateStr, instance) {
                        el.dataset.fpLastVal = dateStr;
                        el.dispatchEvent(new Event('input', { bubbles: true }));
                        el.dispatchEvent(new Event('change', { bubbles: true }));
                    },
                };

                let fp;
                if (mode === 'month' && typeof monthSelectPlugin !== 'undefined') {
                    fp = flatpickr(el, Object.assign({}, baseConfig, {
                        plugins: [
                            new monthSelectPlugin({
                                shorthand: false,
                                dateFormat: 'Y-m',
                                altFormat: 'F Y',
                            }),
                        ],
                    }));
                    if (fp.altInput) {
                        fp.altInput.placeholder = el.getAttribute('placeholder') || 'Pilih Bulan...';
                        fp.altInput.readOnly = true;
                    }
                } else {
                    fp = flatpickr(el, Object.assign({}, baseConfig, {
                        dateFormat: 'Y-m-d',
                        altFormat: 'd M Y',
                    }));
                    if (fp.altInput) {
                        fp.altInput.placeholder = el.getAttribute('placeholder') || 'Pilih Tanggal...';
                        fp.altInput.readOnly = true;
                    }
                }

                el.dataset.fpLastVal = initialVal;
                trackedInputs.push({ el: el, fp: fp });
            });
        }

        function syncAlpineValues() {
            trackedInputs.forEach(function (item) {
                const currentVal = item.el.value || '';
                if (currentVal !== (item.el.dataset.fpLastVal || '')) {
                    item.el.dataset.fpLastVal = currentVal;
                    if (currentVal) {
                        item.fp.setDate(currentVal, false);
                    } else {
                        item.fp.clear(false);
                    }
                }
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', setupCalendars);
        } else {
            setupCalendars();
        }

        // Sinkronkan nilai saat modal Alpine.js (Edit Anggota / Catat Pembayaran) dibuka
        document.addEventListener('click', function () {
            setTimeout(syncAlpineValues, 60);
        });
    })();
</script>
@stack('scripts')

    @include('partials.jbg-enhancements')
</body>
</html>
