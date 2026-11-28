@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Ringkasan dataset laptop dan riwayat rekomendasi MOORA')

@section('header_actions')
    <a href="{{ route('prediksi.create') }}"
       class="min-h-[44px] px-4 py-2 rounded-lg bg-[#18181B] hover:bg-[#27272A] active:scale-[0.98] text-white text-sm font-medium inline-flex items-center gap-2 transition-all">
        <i data-lucide="calculator" stroke-width="1.5" class="w-4 h-4" aria-hidden="true"></i>
        <span>Mulai Prediksi Baru</span>
    </a>
@endsection

@section('content')
<div class="space-y-6">

    <!-- 4 Kartu Statistik Sejajar (Staggered Entrance) -->
    <section aria-label="Statistik Dataset dan Riwayat">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Kartu 1: Total Laptop -->
            <a href="{{ route('laptop.index') }}"
               class="animate-fade-up bg-white border border-zinc-200/80 rounded-xl p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)] flex flex-col justify-between transition-all duration-200 hover:-translate-y-0.5 hover:border-zinc-300 hover:shadow-sm group">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-medium text-zinc-500">Katalog Laptop</span>
                    <div class="w-8 h-8 rounded-lg bg-zinc-100 border border-zinc-200/60 flex items-center justify-center text-zinc-700 group-hover:bg-zinc-900 group-hover:text-white transition-colors">
                        <i data-lucide="laptop-2" stroke-width="1.5" class="w-4 h-4" aria-hidden="true"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="text-2xl font-semibold text-zinc-900 font-mono tabular-nums">
                        {{ number_format($stats['total_laptop'], 0, ',', '.') }}
                    </div>
                    <div class="mt-1 text-xs text-zinc-500">
                        {{ number_format($stats['total_laptop'], 0, ',', '.') }} unit tersedia
                    </div>
                </div>
            </a>

            <!-- Kartu 2: Total Kriteria -->
            <a href="{{ route('kriteria.index') }}"
               class="animate-fade-up delay-50 bg-white border border-zinc-200/80 rounded-xl p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)] flex flex-col justify-between transition-all duration-200 hover:-translate-y-0.5 hover:border-zinc-300 hover:shadow-sm group">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-medium text-zinc-500">Kriteria Evaluasi</span>
                    <div class="w-8 h-8 rounded-lg bg-zinc-100 border border-zinc-200/60 flex items-center justify-center text-zinc-700 group-hover:bg-zinc-900 group-hover:text-white transition-colors">
                        <i data-lucide="sliders-horizontal" stroke-width="1.5" class="w-4 h-4" aria-hidden="true"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="text-2xl font-semibold text-zinc-900 font-mono tabular-nums">
                        {{ $stats['total_kriteria'] }}
                    </div>
                    <div class="mt-1 text-xs text-zinc-500 flex items-center gap-1.5">
                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200/60">4 Benefit</span>
                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[11px] font-medium bg-rose-50 text-rose-700 border border-rose-200/60">1 Cost</span>
                    </div>
                </div>
            </a>

            <!-- Kartu 3: Total Riwayat Prediksi -->
            <a href="{{ route('prediksi.index') }}"
               class="animate-fade-up delay-100 bg-white border border-zinc-200/80 rounded-xl p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)] flex flex-col justify-between transition-all duration-200 hover:-translate-y-0.5 hover:border-zinc-300 hover:shadow-sm group">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-medium text-zinc-500">Riwayat Prediksi</span>
                    <div class="w-8 h-8 rounded-lg bg-zinc-100 border border-zinc-200/60 flex items-center justify-center text-zinc-700 group-hover:bg-zinc-900 group-hover:text-white transition-colors">
                        <i data-lucide="history" stroke-width="1.5" class="w-4 h-4" aria-hidden="true"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="text-2xl font-semibold text-zinc-900 font-mono tabular-nums">
                        {{ number_format($stats['total_prediksi'], 0, ',', '.') }}
                    </div>
                    <div class="mt-1 text-xs text-zinc-500">
                        Riwayat tersimpan
                    </div>
                </div>
            </a>

            <!-- Kartu 4: Rentang Harga Dataset -->
            <div class="animate-fade-up delay-150 bg-white border border-zinc-200/80 rounded-xl p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)] flex flex-col justify-between">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-medium text-zinc-500">Rentang Harga</span>
                    <div class="w-8 h-8 rounded-lg bg-zinc-100 border border-zinc-200/60 flex items-center justify-center text-zinc-700">
                        <i data-lucide="tag" stroke-width="1.5" class="w-4 h-4" aria-hidden="true"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="text-sm sm:text-base font-semibold text-zinc-900 font-mono tabular-nums tracking-tight leading-snug">
                        Rp {{ number_format($stats['min_price'], 0, ',', '.') }}
                        <span class="text-zinc-500 font-normal block text-xs">s/d Rp {{ number_format($stats['max_price'], 0, ',', '.') }}</span>
                    </div>
                    <div class="mt-1 text-xs text-zinc-500">
                        Harga termurah hingga tertinggi
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Banner / Kartu Aksi Minimalis -->
    <section aria-label="Aksi Cepat Perhitungan MOORA" class="animate-fade-up delay-150">
        <div class="bg-white border border-zinc-200/80 rounded-xl p-6 shadow-[0_1px_2px_rgba(0,0,0,0.03)] flex flex-col md:flex-row md:items-center md:justify-between gap-5">
            <div class="space-y-1 max-w-2xl">
                <h2 class="text-base font-semibold text-zinc-900">
                    Cari Laptop Sesuai Anggaran & Kebutuhan
                </h2>
                <p class="text-sm text-zinc-500 leading-relaxed">
                    Tentukan batas harga maksimal dan pilih profil prioritas (Standar, Gaming, Programming, atau Kuliah) untuk melihat 20 laptop dengan skor rasio MOORA tertinggi.
                </p>
            </div>
            <div class="shrink-0 flex flex-wrap items-center gap-3">
                <a href="{{ route('kriteria.index') }}"
                   class="min-h-[44px] px-4 py-2.5 rounded-lg border border-zinc-200/80 bg-white hover:bg-zinc-50 hover:border-zinc-300 active:scale-[0.98] text-zinc-700 text-sm font-medium inline-flex items-center gap-2 transition-all">
                    <i data-lucide="sliders-horizontal" stroke-width="1.5" class="w-4 h-4" aria-hidden="true"></i>
                    <span>Bobot Kriteria</span>
                </a>
                <a href="{{ route('prediksi.create') }}"
                   class="min-h-[44px] px-5 py-2.5 rounded-lg bg-[#18181B] hover:bg-[#27272A] active:scale-[0.98] text-white text-sm font-medium inline-flex items-center gap-2 transition-all">
                    <i data-lucide="calculator" stroke-width="1.5" class="w-4 h-4" aria-hidden="true"></i>
                    <span>Mulai Prediksi Baru</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Tabel Ringkas: 5 Riwayat Prediksi Terbaru -->
    <section aria-label="5 Riwayat Prediksi Terbaru" class="animate-fade-up delay-200 bg-white border border-zinc-200/80 rounded-xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
        <div class="px-5 py-4 border-b border-zinc-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-sm font-semibold text-zinc-900">5 Riwayat Prediksi Terbaru</h2>
                <p class="text-xs text-zinc-500 mt-0.5">Sesi pencarian terakhir beserta rekomendasi peringkat pertama</p>
            </div>
            <a href="{{ route('prediksi.index') }}"
               class="min-h-[44px] px-3.5 py-2 rounded-lg border border-zinc-200/80 bg-white hover:bg-zinc-50 hover:border-zinc-300 active:scale-[0.98] text-xs font-medium text-zinc-700 inline-flex items-center gap-1.5 self-start sm:self-auto transition-all">
                <span>Semua Riwayat</span>
                <i data-lucide="chevron-right" stroke-width="1.5" class="w-3.5 h-3.5" aria-hidden="true"></i>
            </a>
        </div>

        @if($riwayatTerbaru->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-zinc-200/80 bg-zinc-50/70 text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
                            <th scope="col" class="py-3 px-5">Tanggal</th>
                            <th scope="col" class="py-3 px-5 text-right">Batas Harga</th>
                            <th scope="col" class="py-3 px-5 text-right">Kandidat</th>
                            <th scope="col" class="py-3 px-5">Rekomendasi #1</th>
                            <th scope="col" class="py-3 px-5 text-right">Nilai MOORA</th>
                            <th scope="col" class="py-3 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200/80 text-sm">
                        @foreach ($riwayatTerbaru as $item)
                            @php
                                $topHasil  = $item->topHasil;
                                $topLaptop = $topHasil?->laptop;
                            @endphp
                            <tr class="hover:bg-zinc-50/80 transition-colors">
                                <td class="py-3.5 px-5 whitespace-nowrap">
                                    <div class="font-medium text-zinc-900">{{ $item->tanggal_prediksi }}</div>
                                    <div class="text-xs text-zinc-500 font-mono tabular-nums">#{{ $item->id_prediksi }}</div>
                                </td>
                                <td class="py-3.5 px-5 text-right font-mono tabular-nums font-medium text-zinc-900 whitespace-nowrap">
                                    Rp {{ number_format($item->batas_harga, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-5 text-right font-mono tabular-nums text-zinc-700 whitespace-nowrap">
                                    Top {{ $item->hasil_prediksi_count }}
                                </td>
                                <td class="py-3.5 px-5">
                                    @if ($topLaptop)
                                        <div class="font-medium text-zinc-900">{{ $topLaptop->nama_lengkap }}</div>
                                        <div class="text-xs text-zinc-500 font-mono tabular-nums">
                                            Rp {{ number_format($topLaptop->price, 0, ',', '.') }} · {{ number_format($topLaptop->ram_gb, 0) }} GB RAM
                                        </div>
                                    @else
                                        <span class="text-xs text-zinc-500">Data tidak tersedia</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-5 text-right font-mono tabular-nums font-semibold text-zinc-900 whitespace-nowrap">
                                    {{ $topHasil ? number_format($topHasil->nilai_moora, 8, '.', '') : '0.00000000' }}
                                </td>
                                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                    <a href="{{ route('prediksi.show', $item->id_prediksi) }}"
                                       class="min-h-[44px] px-3.5 py-2 rounded-lg border border-zinc-200/80 bg-white hover:bg-zinc-100 hover:border-zinc-300 active:scale-[0.98] text-xs font-medium text-zinc-900 inline-flex items-center gap-1.5 transition-all">
                                        <i data-lucide="eye" stroke-width="1.5" class="w-3.5 h-3.5" aria-hidden="true"></i>
                                        <span>Lihat</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <!-- Empty State (R-27) -->
            <div class="p-10 text-center space-y-3">
                <div class="w-10 h-10 rounded-xl bg-zinc-100 border border-zinc-200/80 mx-auto flex items-center justify-center text-zinc-600">
                    <i data-lucide="inbox" stroke-width="1.5" class="w-5 h-5" aria-hidden="true"></i>
                </div>
                <div class="space-y-1">
                    <h3 class="text-sm font-semibold text-zinc-900">Belum Ada Riwayat Prediksi</h3>
                    <p class="text-xs text-zinc-500 max-w-sm mx-auto">
                        Mulai pencarian pertama dengan memasukkan batas anggaran maksimal dalam Rupiah.
                    </p>
                </div>
                <div class="pt-1">
                    <a href="{{ route('prediksi.create') }}"
                       class="min-h-[44px] px-4 py-2 rounded-lg bg-[#18181B] hover:bg-[#27272A] active:scale-[0.98] text-white text-xs font-medium inline-flex items-center gap-2 transition-all">
                        <i data-lucide="calculator" stroke-width="1.5" class="w-3.5 h-3.5" aria-hidden="true"></i>
                        <span>Mulai Prediksi Pertama</span>
                    </a>
                </div>
            </div>
        @endif
    </section>

</div>
@endsection
