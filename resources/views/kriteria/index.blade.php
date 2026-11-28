@extends('layouts.app')

@section('title', 'Data Kriteria')
@section('page_title', 'Data Kriteria')
@section('page_subtitle', 'Parameter 5 kriteria, distribusi bobot, dan rumus optimasi MOORA')

@section('header_actions')
    <a href="{{ route('prediksi.create') }}"
       class="min-h-[44px] px-3.5 py-2 rounded-lg bg-[#18181B] hover:bg-[#27272A] active:scale-[0.98] text-white text-xs font-medium inline-flex items-center gap-1.5 transition-all">
        <i data-lucide="calculator" stroke-width="1.5" class="w-3.5 h-3.5" aria-hidden="true"></i>
        <span>Mulai Prediksi</span>
    </a>
@endsection

@section('content')
@php
    $segmentStyles = [
        'C01' => ['bg' => 'bg-zinc-900',    'dot' => 'bg-zinc-900',    'text' => 'text-white'],
        'C02' => ['bg' => 'bg-zinc-700',    'dot' => 'bg-zinc-700',    'text' => 'text-white'],
        'C03' => ['bg' => 'bg-zinc-500',    'dot' => 'bg-zinc-500',    'text' => 'text-white'],
        'C04' => ['bg' => 'bg-zinc-300',    'dot' => 'bg-zinc-300',    'text' => 'text-zinc-900'],
        'C05' => ['bg' => 'bg-rose-600',    'dot' => 'bg-rose-600',    'text' => 'text-white'],
    ];
@endphp

<div class="space-y-6" x-data="{ activeSegment: null }">

    <!-- Stacked Weight Distribution Bar (100%) -->
    <section aria-label="Visualisasi Komposisi Bobot MOORA" class="animate-fade-up bg-white border border-zinc-200/80 rounded-xl p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)] space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="text-sm font-semibold text-zinc-900">Distribusi Bobot Standar (Acuan Jurnal = 100%)</h2>
                <p class="text-xs text-zinc-500 mt-0.5">Arahkan kursor atau sentuh segmen kriteria untuk menyorot porsi bobot</p>
            </div>
            <div class="text-xs font-mono tabular-nums text-zinc-600">
                <span x-show="!activeSegment">75% Benefit · 25% Cost</span>
                <span x-show="activeSegment" x-cloak class="font-semibold text-zinc-900" x-text="activeSegment"></span>
            </div>
        </div>

        <!-- Stacked Horizontal Bar -->
        <div class="h-8 w-full rounded-xl overflow-hidden flex p-0.5 bg-zinc-100 border border-zinc-200/80 gap-0.5" role="img" aria-label="Diagram batang distribusi bobot C01 30%, C02 25%, C03 10%, C04 10%, C05 25%">
            @foreach ($kriteria as $item)
                @php
                    $pct = round((float) $item->bobot * 100);
                    $st  = $segmentStyles[$item->kode_kriteria] ?? ['bg' => 'bg-zinc-800', 'text' => 'text-white'];
                    $lbl = "{$item->kode_kriteria} {$item->nama_kriteria}: {$pct}% ({$item->jenis})";
                @endphp
                <button type="button"
                        style="width: {{ $pct }}%"
                        @mouseenter="activeSegment = '{{ $lbl }}'"
                        @mouseleave="activeSegment = null"
                        @focus="activeSegment = '{{ $lbl }}'"
                        @blur="activeSegment = null"
                        @click="activeSegment = (activeSegment === '{{ $lbl }}' ? null : '{{ $lbl }}')"
                        class="h-full first:rounded-l-lg last:rounded-r-lg {{ $st['bg'] }} {{ $st['text'] }} text-[11px] font-mono tabular-nums font-semibold flex items-center justify-center transition-opacity hover:opacity-90 focus:outline-none"
                        title="{{ $lbl }}"
                        aria-label="{{ $lbl }}">
                    <span class="truncate px-1">{{ $item->kode_kriteria }} · {{ $pct }}%</span>
                </button>
            @endforeach
        </div>

        <!-- Legend Ringkas 5 Segmen -->
        <div class="flex flex-wrap items-center justify-between gap-3 pt-1 text-xs">
            <div class="flex flex-wrap items-center gap-4">
                @foreach ($kriteria as $item)
                    @php
                        $pct = round((float) $item->bobot * 100);
                        $st  = $segmentStyles[$item->kode_kriteria] ?? ['dot' => 'bg-zinc-800'];
                    @endphp
                    <div class="inline-flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-xs {{ $st['dot'] }}"></span>
                        <span class="font-mono font-semibold text-zinc-900">{{ $item->kode_kriteria }}</span>
                        <span class="text-zinc-600">{{ $item->nama_kriteria }}</span>
                        <span class="font-mono tabular-nums text-zinc-500">({{ $pct }}%)</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Tabel 5 Kriteria (C01 - C05) dari Database -->
    <section aria-label="Tabel Master Kriteria MOORA" class="animate-fade-up delay-50 bg-white border border-zinc-200/80 rounded-xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
        <div class="px-5 py-4 border-b border-zinc-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="text-sm font-semibold text-zinc-900">5 Kriteria Evaluasi Pemilihan Laptop</h2>
                <p class="text-xs text-zinc-500 mt-0.5">Pemetaan atribut teknis spesifikasi laptop dan jenis optimasi</p>
            </div>
            <span class="px-2.5 py-1 rounded-md bg-zinc-100 border border-zinc-200/70 text-xs font-mono tabular-nums font-semibold text-zinc-800 self-start sm:self-auto">
                {{ $kriteria->count() }} Kriteria
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-zinc-200/80 bg-zinc-50/70 text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
                        <th scope="col" class="py-3 px-5">Kode</th>
                        <th scope="col" class="py-3 px-5">Nama Kriteria</th>
                        <th scope="col" class="py-3 px-5">Atribut Dataset</th>
                        <th scope="col" class="py-3 px-5">Keterangan</th>
                        <th scope="col" class="py-3 px-5">Jenis</th>
                        <th scope="col" class="py-3 px-5 text-right">Bobot Default ($w_j$)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200/80 text-sm">
                    @php $totalBobot = 0; @endphp
                    @foreach ($kriteria as $item)
                        @php
                            $totalBobot += (float) $item->bobot;
                            $meta = $deskripsiMap[$item->kode_kriteria] ?? ['kolom' => '-', 'deskripsi' => '-'];
                        @endphp
                        <tr class="hover:bg-zinc-50/80 transition-colors">
                            <td class="py-3.5 px-5 font-mono tabular-nums font-semibold text-zinc-900 whitespace-nowrap">
                                {{ $item->kode_kriteria }}
                            </td>
                            <td class="py-3.5 px-5 font-semibold text-zinc-900 whitespace-nowrap">
                                {{ $item->nama_kriteria }}
                            </td>
                            <td class="py-3.5 px-5 whitespace-nowrap">
                                <code class="px-2 py-1 rounded bg-zinc-100 border border-zinc-200/70 font-mono text-xs text-zinc-800">
                                    {{ $meta['kolom'] }}
                                </code>
                            </td>
                            <td class="py-3.5 px-5 text-xs text-zinc-500">
                                {{ $meta['deskripsi'] }}
                            </td>
                            <td class="py-3.5 px-5 whitespace-nowrap">
                                @if ($item->jenis === 'Benefit')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                                        Benefit
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200/60">
                                        Cost
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-right font-mono tabular-nums font-semibold text-zinc-900 whitespace-nowrap">
                                {{ number_format($item->bobot, 2, '.', '') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-zinc-200 bg-zinc-50/90 text-sm font-semibold text-zinc-900">
                        <td colspan="5" class="py-3.5 px-5 text-right">
                            Total Bobot ($\sum w_j$)
                        </td>
                        <td class="py-3.5 px-5 text-right font-mono tabular-nums text-zinc-900">
                            {{ number_format($totalBobot, 2, '.', '') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>

    <!-- Tabel Perbandingan 4 Profil Kebutuhan Bobot Dinamis -->
    <section aria-label="Perbandingan 4 Profil Kebutuhan" class="animate-fade-up delay-100 bg-white border border-zinc-200/80 rounded-xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
        <div class="px-5 py-4 border-b border-zinc-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h3 class="text-sm font-semibold text-zinc-900">Perbandingan 4 Profil Prioritas</h3>
                <p class="text-xs text-zinc-500 mt-0.5">Setiap profil mempertahankan jumlah bobot $\sum w_j = 1.00$</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-zinc-200/80 bg-zinc-50/70 text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
                        <th scope="col" class="py-3 px-5">Profil Kebutuhan</th>
                        <th scope="col" class="py-3 px-4 text-right">C01 (CPU)</th>
                        <th scope="col" class="py-3 px-4 text-right">C02 (GPU)</th>
                        <th scope="col" class="py-3 px-4 text-right">C03 (RAM)</th>
                        <th scope="col" class="py-3 px-4 text-right">C04 (Layar)</th>
                        <th scope="col" class="py-3 px-4 text-right">C05 (Harga)</th>
                        <th scope="col" class="py-3 px-5 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200/80 text-xs">
                    @foreach ($profiles as $prof)
                        @php $sumProf = array_sum($prof['weights']); @endphp
                        <tr class="hover:bg-zinc-50/80 transition-colors">
                            <td class="py-3 px-5">
                                <div class="font-semibold text-zinc-900">{{ $prof['label'] }}</div>
                                <div class="text-[11px] text-zinc-500">{{ $prof['subtitle'] }}</div>
                            </td>
                            <td class="py-3 px-4 text-right font-mono tabular-nums text-zinc-900">{{ number_format($prof['weights']['C01'], 2) }}</td>
                            <td class="py-3 px-4 text-right font-mono tabular-nums text-zinc-900">{{ number_format($prof['weights']['C02'], 2) }}</td>
                            <td class="py-3 px-4 text-right font-mono tabular-nums text-zinc-900">{{ number_format($prof['weights']['C03'], 2) }}</td>
                            <td class="py-3 px-4 text-right font-mono tabular-nums text-zinc-900">{{ number_format($prof['weights']['C04'], 2) }}</td>
                            <td class="py-3 px-4 text-right font-mono tabular-nums text-zinc-900">{{ number_format($prof['weights']['C05'], 2) }}</td>
                            <td class="py-3 px-5 text-right font-mono tabular-nums font-semibold text-zinc-900">{{ number_format($sumProf, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <!-- Kartu Informasi Rumus Normalisasi dan Optimasi MOORA (Staggered Entrance) -->
    <section aria-label="Rumus Matematika Metode MOORA" class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <!-- Tahap 1: Matriks Normalisasi -->
        <div class="animate-fade-up delay-100 bg-white border border-zinc-200/80 rounded-xl p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)] flex flex-col justify-between space-y-4">
            <div class="space-y-1.5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-mono font-semibold text-zinc-500">TAHAP 01</span>
                    <span class="px-2 py-0.5 rounded bg-zinc-100 text-[11px] font-mono text-zinc-700">Normalisasi Vektor</span>
                </div>
                <h3 class="text-sm font-semibold text-zinc-900">Matriks Normalisasi ($x_{ij}^*$)</h3>
                <p class="text-xs text-zinc-500 leading-relaxed">
                    Nilai kriteria ($x_{ij}$) dibagi akar kuadrat dari jumlah kuadrat seluruh alternatif ($m$) pada kriteria ke-$j$.
                </p>
            </div>

            <div class="p-3.5 rounded-lg bg-zinc-50 border border-zinc-200/70 font-mono text-xs text-zinc-900 space-y-1.5">
                <div class="text-zinc-500 text-[11px]">Pembagi ($D_j$):</div>
                <div>D_j = sqrt( sum_{i=1..m} (x_{ij})^2 )</div>
                <div class="pt-1 text-zinc-500 text-[11px]">Nilai Normalisasi:</div>
                <div class="font-semibold">x_{ij}^* = x_{ij} / D_j</div>
            </div>
        </div>

        <!-- Tahap 2: Matriks Terbobot -->
        <div class="animate-fade-up delay-150 bg-white border border-zinc-200/80 rounded-xl p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)] flex flex-col justify-between space-y-4">
            <div class="space-y-1.5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-mono font-semibold text-zinc-500">TAHAP 02</span>
                    <span class="px-2 py-0.5 rounded bg-zinc-100 text-[11px] font-mono text-zinc-700">Pembobotan</span>
                </div>
                <h3 class="text-sm font-semibold text-zinc-900">Matriks Terbobot ($v_{ij}$)</h3>
                <p class="text-xs text-zinc-500 leading-relaxed">
                    Nilai normalisasi ($x_{ij}^*$) dikalikan dengan bobot kriteria ($w_j$) sesuai profil prioritas yang dipilih.
                </p>
            </div>

            <div class="p-3.5 rounded-lg bg-zinc-50 border border-zinc-200/70 font-mono text-xs text-zinc-900 space-y-1.5">
                <div class="text-zinc-500 text-[11px]">Perkalian Bobot:</div>
                <div class="font-semibold">v_{ij} = w_j * x_{ij}^*</div>
                <div class="pt-1 text-zinc-500 text-[11px]">Syarat Bobot:</div>
                <div>w_1 + w_2 + w_3 + w_4 + w_5 = 1.00</div>
            </div>
        </div>

        <!-- Tahap 3: Optimasi Nilai MOORA (Yi) -->
        <div class="animate-fade-up delay-200 bg-white border border-zinc-200/80 rounded-xl p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)] flex flex-col justify-between space-y-4">
            <div class="space-y-1.5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-mono font-semibold text-zinc-500">TAHAP 03</span>
                    <span class="px-2 py-0.5 rounded bg-zinc-900 text-[11px] font-mono text-white">Skor Akhir ($Y_i$)</span>
                </div>
                <h3 class="text-sm font-semibold text-zinc-900">Nilai Optimasi MOORA ($Y_i$)</h3>
                <p class="text-xs text-zinc-500 leading-relaxed">
                    Jumlah nilai terbobot <span class="text-emerald-700 font-medium">Benefit</span> (`C01`..`C04`) dikurangi nilai terbobot <span class="text-rose-700 font-medium">Cost</span> (`C05`).
                </p>
            </div>

            <div class="p-3.5 rounded-lg bg-zinc-50 border border-zinc-200/70 font-mono text-xs text-zinc-900 space-y-1.5">
                <div class="text-zinc-500 text-[11px]">Rumus Optimasi:</div>
                <div class="font-semibold">Y_i = sum(Benefit) - sum(Cost)</div>
                <div class="pt-1 text-zinc-500 text-[11px]">Rincian Kriteria:</div>
                <div>Y_i = (v_{i,1} + v_{i,2} + v_{i,3} + v_{i,4}) - v_{i,5}</div>
            </div>
        </div>
    </section>

</div>
@endsection
