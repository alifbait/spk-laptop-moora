<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') · MOORA SPK Laptop Selector</title>

    <!-- Google Fonts: Inter & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        mono: ['JetBrains Mono', 'ui-monospace', 'SFMono-Regular', 'monospace'],
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        [x-cloak] { display: none !important; }

        /* R-39 Base Interaction Affordances */
        a[href],
        button:not(:disabled),
        summary,
        select:not(:disabled),
        input[type="range"]:not(:disabled),
        label[for],
        [role="button"]:not([aria-disabled="true"]),
        [role="radio"]:not([aria-disabled="true"]),
        [role="tab"]:not([aria-disabled="true"]) {
            cursor: pointer;
        }
        button:disabled,
        select:disabled,
        input:disabled,
        [aria-disabled="true"] {
            cursor: not-allowed;
        }

        /* R-32 Keyboard Focus Visibility (WCAG 3:1+ contrast) */
        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        summary:focus-visible,
        [role="radio"]:focus-visible,
        [role="tab"]:focus-visible {
            outline: 2px solid #18181B;
            outline-offset: 2px;
        }

        /* Tahap 4: Staggered Entrance & Smooth Bar Growth Animations */
        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @keyframes growBarWidth {
            from {
                transform: scaleX(0);
            }
            to {
                transform: scaleX(1);
            }
        }
        .animate-fade-up {
            animation: fadeSlideUp 400ms cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .animate-grow-bar {
            transform-origin: left center;
            animation: growBarWidth 600ms cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .delay-50  { animation-delay: 50ms; }
        .delay-100 { animation-delay: 100ms; }
        .delay-150 { animation-delay: 150ms; }
        .delay-200 { animation-delay: 200ms; }

        /* Custom Range Slider Styling (Minimalist Zinc) */
        input[type="range"].moora-slider {
            -webkit-appearance: none;
            appearance: none;
            height: 6px;
            border-radius: 9999px;
            background: #E4E4E7;
        }
        input[type="range"].moora-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 18px;
            height: 18px;
            border-radius: 9999px;
            background: #18181B;
            border: 2px solid #FFFFFF;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.25);
            transition: transform 150ms ease, background-color 150ms ease;
        }
        input[type="range"].moora-slider::-webkit-slider-thumb:hover {
            transform: scale(1.1);
            background: #27272A;
        }
        input[type="range"].moora-slider::-moz-range-thumb {
            width: 18px;
            height: 18px;
            border-radius: 9999px;
            background: #18181B;
            border: 2px solid #FFFFFF;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.25);
            transition: transform 150ms ease, background-color 150ms ease;
        }

        /* R-39 Reduced Motion Support */
        @media (prefers-reduced-motion: reduce) {
            *, ::before, ::after {
                animation-duration: 0.01ms !important;
                animation-delay: 0ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }

        /* Tahap 3 & 4: Aturan Cetak / Simpan PDF (@media print) */
        @media print {
            @page {
                size: A4 landscape;
                margin: 12mm;
            }
            body {
                background-color: #FFFFFF !important;
                color: #18181B !important;
            }
            aside[aria-label="Sidebar Utama"],
            header,
            footer,
            .no-print {
                display: none !important;
            }
            .lg\:pl-60 {
                padding-left: 0 !important;
            }
            #main-content {
                max-width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .print-only {
                display: block !important;
            }
            .overflow-x-auto {
                overflow: visible !important;
            }
            table {
                width: 100% !important;
                page-break-inside: auto;
            }
            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
            thead {
                display: table-header-group;
            }
        }
    </style>
</head>
<body class="min-h-full bg-[#FAFAFA] text-[#18181B] font-sans antialiased selection:bg-zinc-900 selection:text-white"
      x-data="{ sidebarOpen: false }"
      @keydown.window.escape="sidebarOpen = false">

    <!-- Skip Link for Keyboard Accessibility (R-32) -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2.5 focus:bg-zinc-900 focus:text-white focus:rounded-lg focus:text-sm focus:font-medium">
        Langsung ke konten utama
    </a>

    <!-- Mobile Backdrop Overlay -->
    <div x-show="sidebarOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="sidebarOpen = false"
         class="fixed inset-0 z-40 bg-zinc-900/40 backdrop-blur-[1px] lg:hidden"
         aria-hidden="true"></div>

    <!-- Fixed Left Sidebar (240px / w-60) -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-50 w-60 bg-white border-r border-zinc-200/80 flex flex-col justify-between transition-transform duration-200 ease-out lg:translate-x-0"
           aria-label="Sidebar Utama">

        <div>
            <!-- Brand Header -->
            <div class="h-16 px-5 flex items-center justify-between border-b border-zinc-200/80">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group focus:outline-none">
                    <div class="w-9 h-9 rounded-lg bg-zinc-900 text-white flex items-center justify-center shrink-0 group-hover:bg-zinc-800 transition-colors">
                        <i data-lucide="laptop" stroke-width="1.5" class="w-5 h-5" aria-hidden="true"></i>
                    </div>
                    <div>
                        <div class="text-sm font-semibold tracking-tight text-zinc-900 leading-none">MOORA SPK</div>
                        <div class="text-xs text-zinc-500 mt-1 leading-none">Laptop Selector</div>
                    </div>
                </a>

                <!-- Close Sidebar on Mobile (Min 44x44px Tap Target) -->
                <button type="button"
                        @click="sidebarOpen = false"
                        class="lg:hidden min-w-[44px] min-h-[44px] -mr-2 inline-flex items-center justify-center rounded-lg text-zinc-500 hover:text-zinc-900 hover:bg-zinc-100 active:scale-[0.98] transition-all"
                        aria-label="Tutup menu navigasi">
                    <i data-lucide="x" stroke-width="1.5" class="w-5 h-5" aria-hidden="true"></i>
                </button>
            </div>

            <!-- Navigation Menu (5 Items) -->
            <nav class="p-3 space-y-1" aria-label="Menu Utama">
                @php
                    $navItems = [
                        [
                            'label'  => 'Dashboard',
                            'route'  => 'dashboard',
                            'icon'   => 'layout-dashboard',
                            'active' => request()->routeIs('dashboard'),
                        ],
                        [
                            'label'  => 'Prediksi MOORA',
                            'route'  => 'prediksi.create',
                            'icon'   => 'calculator',
                            'active' => request()->routeIs('prediksi.create'),
                        ],
                        [
                            'label'  => 'Riwayat & Hasil',
                            'route'  => 'prediksi.index',
                            'icon'   => 'history',
                            'active' => request()->routeIs('prediksi.index') || request()->routeIs('prediksi.show'),
                        ],
                        [
                            'label'  => 'Data Laptop',
                            'route'  => 'laptop.index',
                            'icon'   => 'laptop-2',
                            'active' => request()->routeIs('laptop.*'),
                        ],
                        [
                            'label'  => 'Data Kriteria',
                            'route'  => 'kriteria.index',
                            'icon'   => 'sliders-horizontal',
                            'active' => request()->routeIs('kriteria.*'),
                        ],
                    ];
                @endphp

                @foreach ($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       @if($item['active']) aria-current="page" @endif
                       class="min-h-[44px] px-3 py-2.5 rounded-lg text-sm flex items-center gap-3 transition-all active:scale-[0.99] {{ $item['active'] ? 'bg-[#F4F4F5] text-zinc-900 font-medium' : 'text-zinc-500 hover:text-zinc-900 hover:bg-zinc-100/70' }}">
                        <i data-lucide="{{ $item['icon'] }}" stroke-width="1.5" class="w-4 h-4 shrink-0 {{ $item['active'] ? 'text-zinc-900' : 'text-zinc-500' }}" aria-hidden="true"></i>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>
        </div>

        <!-- Sidebar Footer Minimalis -->
        <div class="p-4 border-t border-zinc-200/80 bg-zinc-50/40">
            <div class="flex items-center justify-between text-xs text-zinc-500">
                <span>Computer Prices 2025</span>
                <span class="font-mono tabular-nums font-medium text-zinc-700">5 Kriteria</span>
            </div>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="lg:pl-60 flex flex-col min-h-screen">
        <!-- Lightweight Top Bar -->
        <header class="sticky top-0 z-30 bg-white/95 backdrop-blur-xs border-b border-zinc-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <!-- Mobile Drawer Toggle Button (Min 44x44px Tap Target + Label) -->
                    <button type="button"
                            @click="sidebarOpen = true"
                            class="lg:hidden min-h-[44px] px-3 -ml-2 inline-flex items-center gap-2 rounded-lg border border-zinc-200/80 bg-white text-zinc-700 hover:text-zinc-900 hover:bg-zinc-50 active:scale-[0.98] text-xs font-medium transition-all"
                            aria-label="Buka menu navigasi"
                            :aria-expanded="sidebarOpen.toString()">
                        <i data-lucide="menu" stroke-width="1.5" class="w-4 h-4" aria-hidden="true"></i>
                        <span>Menu</span>
                    </button>

                    <div class="min-w-0">
                        <h1 class="text-base sm:text-lg font-semibold text-zinc-900 tracking-tight truncate">
                            @yield('page_title', 'Dashboard')
                        </h1>
                        @hasSection('page_subtitle')
                            <p class="text-xs text-zinc-500 truncate hidden sm:block">
                                @yield('page_subtitle')
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Optional Topbar Right Action Slot -->
                <div class="flex items-center gap-2 shrink-0">
                    @yield('header_actions')
                </div>
            </div>
        </header>

        <!-- Main Landmark -->
        <main id="main-content" class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
            @yield('content')
        </main>

        <!-- Clean Minimal Footer Landmark -->
        <footer class="border-t border-zinc-200/80 bg-white mt-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-zinc-500">
                <div>
                    MOORA SPK · Sistem Rekomendasi Pemilihan Laptop
                </div>
                <div>
                    Dataset Computer Prices 2025
                </div>
            </div>
        </footer>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                lucide.createIcons();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
