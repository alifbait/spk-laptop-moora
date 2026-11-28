@extends('layouts.app')

@section('title', 'Data Laptop')
@section('page_title', 'Data Laptop')
@section('page_subtitle', 'Katalog 59.844 spesifikasi laptop dari dataset Computer Prices 2025')

@section('header_actions')
    <a href="{{ route('prediksi.create') }}"
       class="min-h-[44px] px-3.5 py-2 rounded-lg bg-[#18181B] hover:bg-[#27272A] active:scale-[0.98] text-white text-xs font-medium inline-flex items-center gap-1.5 transition-all">
        <i data-lucide="calculator" stroke-width="1.5" class="w-3.5 h-3.5" aria-hidden="true"></i>
        <span>Cari Rekomendasi</span>
    </a>
@endsection

@section('content')
@php
    $popularBrands = ['ASUS', 'Lenovo', 'HP', 'Dell', 'Acer', 'MSI', 'Apple', 'Samsung', 'Razer', 'Gigabyte'];
@endphp

<div class="space-y-6" x-data="{ searchQuery: {{ Js::from($search) }} }">

    <!-- Tabel Spesifikasi Lengkap + Search Bar & Quick Brand Chips -->
    <section aria-label="Tabel Master Data Laptop" class="animate-fade-up bg-white border border-zinc-200/80 rounded-xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
        <!-- Toolbar: Info Total & Search Bar Minimalis Kanan Atas -->
        <div class="p-5 border-b border-zinc-200/80 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-sm font-semibold text-zinc-900">Katalog Alternatif Laptop</h2>
                    <span class="px-2.5 py-1 rounded-md bg-zinc-100 border border-zinc-200/70 text-xs font-mono tabular-nums font-semibold text-zinc-800">
                        {{ number_format($totalLaptop, 0, ',', '.') }} Unit
                    </span>
                    @if (!empty($search))
                        <span class="px-2.5 py-1 rounded-md bg-zinc-900 text-white text-xs font-medium">
                            "{{ $search }}" ({{ number_format($paginator->total(), 0, ',', '.') }})
                        </span>
                    @endif
                </div>

                <!-- Form Pencarian Merek / Model dengan Tombol Clear (x) -->
                <form action="{{ route('laptop.index') }}" method="GET" x-ref="searchForm" class="w-full sm:w-80 flex items-center gap-2">
                    <label for="search-laptop" class="sr-only">Cari merek atau model laptop</label>
                    <div class="relative flex-1 flex items-center">
                        <i data-lucide="search" stroke-width="1.5" class="w-4 h-4 text-zinc-400 absolute left-3 pointer-events-none" aria-hidden="true"></i>
                        <input type="text"
                               id="search-laptop"
                               name="q"
                               x-model="searchQuery"
                               placeholder="Cari merek, model, atau ID..."
                               class="w-full min-h-[44px] pl-9 pr-8 py-2 rounded-lg border border-zinc-300 bg-white text-xs text-zinc-900 placeholder:text-zinc-400 hover:border-zinc-400 focus:border-zinc-900 transition-colors">
                        <button type="button"
                                x-show="searchQuery.length > 0"
                                x-cloak
                                @click="searchQuery = ''; $nextTick(() => $refs.searchForm.submit())"
                                class="absolute right-2.5 w-6 h-6 inline-flex items-center justify-center rounded-md text-zinc-400 hover:text-zinc-900 hover:bg-zinc-100 transition-colors"
                                aria-label="Bersihkan kata kunci pencarian">
                            <i data-lucide="x" stroke-width="1.5" class="w-3.5 h-3.5" aria-hidden="true"></i>
                        </button>
                    </div>
                    <button type="submit"
                            class="min-h-[44px] px-4 py-2 rounded-lg bg-[#18181B] hover:bg-[#27272A] active:scale-[0.98] text-white text-xs font-medium transition-all">
                        Cari
                    </button>
                </form>
            </div>

            <!-- Deretan Chip Filter Merek Cepat -->
            <div class="flex flex-wrap items-center gap-1.5 pt-1">
                <span class="text-xs text-zinc-500 mr-1">Filter merek:</span>
                <a href="{{ route('laptop.index') }}"
                   class="min-h-[34px] px-3 py-1 rounded-lg border text-xs font-medium inline-flex items-center active:scale-[0.98] transition-all {{ empty($search) ? 'bg-zinc-900 text-white border-zinc-900' : 'bg-white text-zinc-700 border-zinc-200/80 hover:bg-zinc-50 hover:border-zinc-300' }}">
                    Semua
                </a>
                @foreach ($popularBrands as $brand)
                    @php
                        $isActiveBrand = strcasecmp($search, $brand) === 0;
                    @endphp
                    <a href="{{ route('laptop.index', ['q' => $brand]) }}"
                       class="min-h-[34px] px-3 py-1 rounded-lg border text-xs font-medium inline-flex items-center active:scale-[0.98] transition-all {{ $isActiveBrand ? 'bg-zinc-900 text-white border-zinc-900' : 'bg-white text-zinc-700 border-zinc-200/80 hover:bg-zinc-50 hover:border-zinc-300' }}">
                        {{ $brand }}
                    </a>
                @endforeach
            </div>
        </div>

        @if ($paginator->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-zinc-200/80 bg-zinc-50/70 text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
                            <th scope="col" class="py-3 px-4 text-right">ID Dataset</th>
                            <th scope="col" class="py-3 px-4">Merek</th>
                            <th scope="col" class="py-3 px-4">Model</th>
                            <th scope="col" class="py-3 px-4 text-right">Tahun</th>
                            <th scope="col" class="py-3 px-4 text-right">CPU Tier (<code class="font-mono">C01</code>)</th>
                            <th scope="col" class="py-3 px-4 text-right">GPU Tier (<code class="font-mono">C02</code>)</th>
                            <th scope="col" class="py-3 px-4 text-right">RAM (<code class="font-mono">C03</code>)</th>
                            <th scope="col" class="py-3 px-4 text-right">Refresh Rate (<code class="font-mono">C04</code>)</th>
                            <th scope="col" class="py-3 px-5 text-right">Harga (<code class="font-mono">C05</code>)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200/80 text-xs">
                        @foreach ($paginator as $laptop)
                            <tr class="hover:bg-zinc-50/80 transition-colors">
                                <td class="py-3.5 px-4 text-right font-mono tabular-nums text-zinc-500 whitespace-nowrap">
                                    #{{ $laptop->id_dataset }}
                                </td>
                                <td class="py-3.5 px-4 font-semibold text-zinc-900 whitespace-nowrap">
                                    {{ $laptop->merek }}
                                </td>
                                <td class="py-3.5 px-4 font-medium text-zinc-800">
                                    {{ $laptop->model }}
                                </td>
                                <td class="py-3.5 px-4 text-right font-mono tabular-nums text-zinc-700 whitespace-nowrap">
                                    {{ $laptop->release_year }}
                                </td>
                                <td class="py-3.5 px-4 text-right font-mono tabular-nums text-zinc-900 whitespace-nowrap">
                                    Tier {{ $laptop->cpu_tier }}
                                </td>
                                <td class="py-3.5 px-4 text-right font-mono tabular-nums text-zinc-900 whitespace-nowrap">
                                    Tier {{ $laptop->gpu_tier }}
                                </td>
                                <td class="py-3.5 px-4 text-right font-mono tabular-nums whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-zinc-100 border border-zinc-200/70 text-zinc-800 font-medium">
                                        {{ number_format($laptop->ram_gb, 0) }} GB
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right font-mono tabular-nums whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-zinc-100 border border-zinc-200/70 text-zinc-700">
                                        {{ $laptop->refresh_hz }} Hz
                                    </span>
                                </td>
                                <td class="py-3.5 px-5 text-right font-mono tabular-nums font-semibold text-zinc-900 whitespace-nowrap">
                                    Rp {{ number_format($laptop->price, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Styling Pagination Bersih (Windowed) -->
            @php
                $current = $paginator->currentPage();
                $last    = $paginator->lastPage();
                $start   = max(1, $current - 2);
                $end     = min($last, $current + 2);
            @endphp
            <div class="px-5 py-4 border-t border-zinc-200/80 bg-zinc-50/40 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="text-xs text-zinc-500">
                    Menampilkan
                    <span class="font-mono tabular-nums font-semibold text-zinc-900">{{ number_format($paginator->firstItem(), 0, ',', '.') }}</span>
                    s/d
                    <span class="font-mono tabular-nums font-semibold text-zinc-900">{{ number_format($paginator->lastItem(), 0, ',', '.') }}</span>
                    dari
                    <span class="font-mono tabular-nums font-semibold text-zinc-900">{{ number_format($paginator->total(), 0, ',', '.') }}</span>
                    unit
                </div>

                @if ($paginator->hasPages())
                    <nav role="navigation" aria-label="Navigasi Halaman Data Laptop" class="flex flex-wrap items-center gap-1.5">
                        @if ($paginator->onFirstPage())
                            <span aria-disabled="true"
                                  class="min-h-[40px] px-3 py-2 rounded-lg border border-zinc-200/70 bg-zinc-100 text-zinc-400 text-xs font-medium inline-flex items-center gap-1">
                                <i data-lucide="chevron-left" stroke-width="1.5" class="w-3.5 h-3.5" aria-hidden="true"></i>
                                <span>Sebelumnya</span>
                            </span>
                        @else
                            <a href="{{ $paginator->previousPageUrl() }}"
                               class="min-h-[40px] px-3 py-2 rounded-lg border border-zinc-200/80 bg-white hover:bg-zinc-100 active:scale-[0.98] text-zinc-800 text-xs font-medium inline-flex items-center gap-1 transition-all">
                                <i data-lucide="chevron-left" stroke-width="1.5" class="w-3.5 h-3.5" aria-hidden="true"></i>
                                <span>Sebelumnya</span>
                            </a>
                        @endif

                        @if ($start > 1)
                            <a href="{{ $paginator->url(1) }}"
                               class="min-w-[40px] min-h-[40px] px-3 py-2 rounded-lg border border-zinc-200/80 bg-white hover:bg-zinc-100 active:scale-[0.98] text-zinc-700 text-xs font-mono tabular-nums font-medium inline-flex items-center justify-center transition-all">
                                1
                            </a>
                            @if ($start > 2)
                                <span class="px-1.5 text-xs text-zinc-400 font-mono">...</span>
                            @endif
                        @endif

                        @for ($page = $start; $page <= $end; $page++)
                            @if ($page == $current)
                                <span aria-current="page"
                                      class="min-w-[40px] min-h-[40px] px-3 py-2 rounded-lg bg-[#18181B] text-white text-xs font-mono tabular-nums font-semibold inline-flex items-center justify-center">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $paginator->url($page) }}"
                                   class="min-w-[40px] min-h-[40px] px-3 py-2 rounded-lg border border-zinc-200/80 bg-white hover:bg-zinc-100 active:scale-[0.98] text-zinc-700 text-xs font-mono tabular-nums font-medium inline-flex items-center justify-center transition-all">
                                    {{ $page }}
                                </a>
                            @endif
                        @endfor

                        @if ($end < $last)
                            @if ($end < $last - 1)
                                <span class="px-1.5 text-xs text-zinc-400 font-mono">...</span>
                            @endif
                            <a href="{{ $paginator->url($last) }}"
                               class="min-w-[40px] min-h-[40px] px-3 py-2 rounded-lg border border-zinc-200/80 bg-white hover:bg-zinc-100 active:scale-[0.98] text-zinc-700 text-xs font-mono tabular-nums font-medium inline-flex items-center justify-center transition-all">
                                {{ number_format($last, 0, ',', '.') }}
                            </a>
                        @endif

                        @if ($paginator->hasMorePages())
                            <a href="{{ $paginator->nextPageUrl() }}"
                               class="min-h-[40px] px-3 py-2 rounded-lg border border-zinc-200/80 bg-white hover:bg-zinc-100 active:scale-[0.98] text-zinc-800 text-xs font-medium inline-flex items-center gap-1 transition-all">
                                <span>Berikutnya</span>
                                <i data-lucide="chevron-right" stroke-width="1.5" class="w-3.5 h-3.5" aria-hidden="true"></i>
                            </a>
                        @else
                            <span aria-disabled="true"
                                  class="min-h-[40px] px-3 py-2 rounded-lg border border-zinc-200/70 bg-zinc-100 text-zinc-400 text-xs font-medium inline-flex items-center gap-1">
                                <span>Berikutnya</span>
                                <i data-lucide="chevron-right" stroke-width="1.5" class="w-3.5 h-3.5" aria-hidden="true"></i>
                            </span>
                        @endif
                    </nav>
                @endif
            </div>
        @else
            <!-- Empty State Saat Pencarian Tidak Ditemukan (R-27) -->
            <div class="p-12 text-center space-y-3">
                <div class="w-10 h-10 rounded-xl bg-zinc-100 border border-zinc-200/80 mx-auto flex items-center justify-center text-zinc-600">
                    <i data-lucide="search-x" stroke-width="1.5" class="w-5 h-5" aria-hidden="true"></i>
                </div>
                <div class="space-y-1">
                    <h3 class="text-sm font-semibold text-zinc-900">Laptop Tidak Ditemukan</h3>
                    <p class="text-xs text-zinc-500 max-w-sm mx-auto">
                        Tidak ada merek atau model yang cocok dengan <span class="font-semibold text-zinc-800">"{{ $search }}"</span>.
                    </p>
                </div>
                <div class="pt-1">
                    <a href="{{ route('laptop.index') }}"
                       class="min-h-[44px] px-4 py-2 rounded-lg border border-zinc-200/80 bg-white hover:bg-zinc-50 active:scale-[0.98] text-xs font-medium text-zinc-900 inline-flex items-center gap-2 transition-all">
                        <span>Tampilkan Semua Laptop</span>
                    </a>
                </div>
            </div>
        @endif
    </section>

</div>
@endsection
