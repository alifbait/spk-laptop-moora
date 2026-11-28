@extends('layouts.app')

@section('title', 'Hasil Prediksi #' . $prediksi->id_prediksi)
@section('page_title', 'Hasil Prediksi #' . $prediksi->id_prediksi)
@section('page_subtitle', 'Top 20 rekomendasi laptop dan rincian matriks MOORA')

@section('header_actions')
    <button type="button"
            onclick="window.print()"
            class="no-print min-h-[44px] px-3.5 py-2 rounded-lg border border-zinc-200/80 bg-white hover:bg-zinc-50 hover:border-zinc-300 active:scale-[0.98] text-zinc-800 text-xs font-medium inline-flex items-center gap-1.5 transition-all">
        <i data-lucide="printer" stroke-width="1.5" class="w-3.5 h-3.5" aria-hidden="true"></i>
        <span>Cetak / PDF</span>
    </button>
    <a href="{{ route('prediksi.index') }}"
       class="no-print min-h-[44px] px-3.5 py-2 rounded-lg border border-zinc-200/80 bg-white hover:bg-zinc-50 hover:border-zinc-300 active:scale-[0.98] text-zinc-700 text-xs font-medium inline-flex items-center gap-1.5 transition-all">
        <i data-lucide="arrow-left" stroke-width="1.5" class="w-3.5 h-3.5" aria-hidden="true"></i>
        <span>Riwayat</span>
    </a>
    <a href="{{ route('prediksi.create') }}"
       class="no-print min-h-[44px] px-3.5 py-2 rounded-lg bg-[#18181B] hover:bg-[#27272A] active:scale-[0.98] text-white text-xs font-medium inline-flex items-center gap-1.5 transition-all">
        <i data-lucide="calculator" stroke-width="1.5" class="w-3.5 h-3.5" aria-hidden="true"></i>
        <span>Prediksi Baru</span>
    </a>
@endsection

@section('content')
@php
    // Hitung bobot efektif C01 - C05 dari detail_perhitungan baris pertama tanpa mengubah struktur database
    $bobotEfektifList = [];
    $firstHasil = $hasilPrediksi->first();
    $maxMoora   = $firstHasil ? (float) $firstHasil->nilai_moora : 1.0;
    if ($maxMoora <= 0) {
        $maxMoora = 1.0;
    }

    if ($firstHasil && $firstHasil->detailPerhitungan) {
        foreach ($firstHasil->detailPerhitungan as $det) {
            $krit = $det->kriteria;
            if (!$krit) {
                continue;
            }
            $wEfektif = $det->nilai_normalisasi > 0
                ? round($det->nilai_terbobot / $det->nilai_normalisasi, 2)
                : (float) $krit->bobot;

            $bobotEfektifList[$krit->kode_kriteria] = [
                'kode'  => $krit->kode_kriteria,
                'nama'  => $krit->nama_kriteria,
                'jenis' => $krit->jenis,
                'bobot' => $wEfektif,
            ];
        }
    }

    // Identifikasi nama profil kebutuhan jika cocok dengan salah satu dari 4 profil
    $namaProfilTerdeteksi = 'Kustom / Standar';
    foreach (\App\Services\MooraService::getProfiles() as $profItem) {
        $match = true;
        foreach ($profItem['weights'] as $kCode => $wVal) {
            if (!isset($bobotEfektifList[$kCode]) || abs($bobotEfektifList[$kCode]['bobot'] - $wVal) > 0.011) {
                $match = false;
                break;
            }
        }
        if ($match) {
            $namaProfilTerdeteksi = $profItem['label'];
            break;
        }
    }

    // Siapkan teks ringkasan Top 3 untuk fitur Salin Ringkasan
    $topThree = $hasilPrediksi->take(3);
    $summaryLines = [
        "Rekomendasi Laptop SPK MOORA (#{$prediksi->id_prediksi})",
        "Batas Anggaran: Rp " . number_format($prediksi->batas_harga, 0, ',', '.'),
        "Profil Prioritas: {$namaProfilTerdeteksi}",
        "Top 3 Peringkat Terbaik:",
    ];
    foreach ($topThree as $tItem) {
        $tLap = $tItem->laptop;
        $summaryLines[] = "#{$tItem->peringkat} {$tLap->nama_lengkap} (Rp " . number_format($tLap->price, 0, ',', '.') . " | RAM " . number_format($tLap->ram_gb, 0) . "GB | Skor MOORA: " . number_format($tItem->nilai_moora, 8, '.', '') . ")";
    }
    $summaryClipboardText = implode("\n", $summaryLines);
@endphp

<div class="space-y-6"
     x-data="{
        activeTab: 'peringkat',
        searchTable: '',
        searchMatrix: '',
        copiedToast: false,
        summaryText: {{ Js::from($summaryClipboardText) }},
        copySummary() {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(this.summaryText);
            }
            this.copiedToast = true;
            setTimeout(() => { this.copiedToast = false; }, 3000);
        }
     }">

    <!-- Header Khusus Saat Dicetak / PDF -->
    <div class="hidden print-only pb-4 border-b border-zinc-300">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-lg font-bold text-zinc-900">Laporan Rekomendasi Laptop (Metode MOORA)</h1>
                <p class="text-xs text-zinc-600">
                    Sesi #{{ $prediksi->id_prediksi }} · Tanggal: {{ $prediksi->tanggal_prediksi }} · Profil: {{ $namaProfilTerdeteksi }}
                </p>
            </div>
            <div class="text-right font-mono tabular-nums text-xs text-zinc-700">
                <div>Batas Anggaran: <strong>Rp {{ number_format($prediksi->batas_harga, 0, ',', '.') }}</strong></div>
                <div>Kandidat: Top {{ $hasilPrediksi->count() }} dari {{ number_format($totalLolosDataset, 0, ',', '.') }} unit</div>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div role="status" class="no-print p-4 rounded-xl bg-emerald-50 border border-emerald-200/80 text-emerald-800 text-xs flex items-center gap-2.5">
            <i data-lucide="check-circle-2" stroke-width="1.5" class="w-4 h-4 text-emerald-700 shrink-0" aria-hidden="true"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Header Info Sesi Prediksi + Ringkasan Bobot Efektif C01-C05 -->
    <section aria-label="Informasi Sesi Prediksi" class="animate-fade-up bg-white border border-zinc-200/80 rounded-xl p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)] space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 divide-y sm:divide-y-0 sm:divide-x divide-zinc-200/80">
            <div class="pt-2 sm:pt-0 sm:px-4 first:pl-0 first:pt-0">
                <div class="text-xs text-zinc-500">Sesi & Waktu</div>
                <div class="mt-1 text-sm font-semibold text-zinc-900">
                    <span class="font-mono tabular-nums">#{{ $prediksi->id_prediksi }}</span> · {{ $prediksi->tanggal_prediksi }}
                </div>
            </div>
            <div class="pt-3 sm:pt-0 sm:px-4">
                <div class="text-xs text-zinc-500">Batas Harga Maksimal</div>
                <div class="mt-1 text-base font-semibold text-zinc-900 font-mono tabular-nums text-left sm:text-right">
                    Rp {{ number_format($prediksi->batas_harga, 0, ',', '.') }}
                </div>
            </div>
            <div class="pt-3 sm:pt-0 sm:px-4">
                <div class="text-xs text-zinc-500">Kandidat Lolos Filter</div>
                <div class="mt-1 text-base font-semibold text-zinc-900 font-mono tabular-nums text-left sm:text-right">
                    Top {{ $hasilPrediksi->count() }} <span class="text-xs font-normal text-zinc-500">dari {{ number_format($totalLolosDataset, 0, ',', '.') }} unit</span>
                </div>
            </div>
            <div class="pt-3 sm:pt-0 sm:px-4">
                <div class="text-xs text-zinc-500">Skor MOORA Tertinggi ($Y_1$)</div>
                <div class="mt-1 text-base font-semibold text-zinc-900 font-mono tabular-nums text-left sm:text-right">
                    {{ $firstHasil ? number_format($firstHasil->nilai_moora, 10, '.', '') : '0.0000000000' }}
                </div>
            </div>
        </div>

        @if (count($bobotEfektifList) > 0)
            <!-- Baris Ringkasan Bobot Efektif Sesi Ini -->
            <div class="pt-3.5 border-t border-zinc-200/80 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                <div class="flex items-center gap-2 text-xs">
                    <span class="text-zinc-500">Bobot Efektif Sesi Ini:</span>
                    <span class="px-2 py-0.5 rounded-md bg-zinc-900 text-white font-medium">
                        {{ $namaProfilTerdeteksi }}
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @foreach ($bobotEfektifList as $bItem)
                        <div class="px-2.5 py-1 rounded-lg border text-xs font-mono tabular-nums inline-flex items-center gap-1.5 {{ $bItem['jenis'] === 'Benefit' ? 'bg-emerald-50/70 border-emerald-200/70 text-emerald-800' : 'bg-rose-50/70 border-rose-200/70 text-rose-800' }}">
                            <span class="font-semibold">{{ $bItem['kode'] }}</span>
                            <span class="text-zinc-600 font-sans">{{ $bItem['nama'] }}</span>
                            <span class="font-semibold">{{ number_format($bItem['bobot'], 2, '.', '') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </section>

    <!-- Section Podium Top 3 Rekomendasi -->
    @if ($topThree->count() > 0)
        <section aria-label="Podium Top 3 Rekomendasi Laptop" class="space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h2 class="text-sm font-semibold text-zinc-900">Podium Top 3 Rekomendasi</h2>
                    <p class="text-xs text-zinc-500">Tiga kandidat dengan rasio nilai Benefit terhadap Cost paling optimal</p>
                </div>

                <!-- Tombol Salin Ringkasan ke Clipboard -->
                <button type="button"
                        @click="copySummary()"
                        class="no-print min-h-[38px] px-3 py-1.5 rounded-lg border border-zinc-200/80 bg-white hover:bg-zinc-50 hover:border-zinc-300 active:scale-[0.98] text-xs font-medium text-zinc-800 inline-flex items-center gap-1.5 self-start sm:self-auto transition-all">
                    <i data-lucide="copy" stroke-width="1.5" class="w-3.5 h-3.5 text-zinc-600" aria-hidden="true"></i>
                    <span x-text="copiedToast ? 'Ringkasan Tersalin' : 'Salin Ringkasan Top 3'"></span>
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach ($topThree as $idx => $item)
                    @php
                        $isFirst   = $item->peringkat === 1;
                        $laptop    = $item->laptop;
                        $relPct    = $maxMoora > 0 ? max(8, min(100, round(((float) $item->nilai_moora / $maxMoora) * 100, 1))) : 100;
                        $delayCls  = $idx === 0 ? '' : ($idx === 1 ? 'delay-50' : 'delay-100');
                    @endphp
                    <div class="animate-fade-up {{ $delayCls }} bg-white rounded-xl p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)] flex flex-col justify-between transition-all duration-200 hover:-translate-y-0.5 hover:shadow-sm {{ $isFirst ? 'border-2 border-zinc-900' : 'border border-zinc-200/80 hover:border-zinc-300' }}">
                        <div>
                            <!-- Top Row: Peringkat & Badge -->
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono tabular-nums text-xs font-semibold px-2.5 py-1 rounded-md {{ $isFirst ? 'bg-zinc-900 text-white' : 'bg-zinc-100 text-zinc-800 border border-zinc-200/70' }}">
                                    Peringkat #{{ $item->peringkat }}
                                </span>
                                @if ($isFirst)
                                    <span class="px-2.5 py-1 rounded-md bg-[#18181B] text-white text-[11px] font-medium">
                                        Rekomendasi Terbaik
                                    </span>
                                @else
                                    <span class="font-mono tabular-nums text-xs text-zinc-500">
                                        ID #{{ $laptop->id_dataset }}
                                    </span>
                                @endif
                            </div>

                            <!-- Nama Merek & Model -->
                            <div class="mt-4">
                                <div class="text-xs font-medium text-zinc-500">{{ $laptop->merek }} · {{ $laptop->release_year }}</div>
                                <h3 class="text-base font-semibold text-zinc-900 mt-0.5 leading-snug">
                                    {{ $laptop->nama_lengkap }}
                                </h3>
                            </div>

                            <!-- Spesifikasi Ringkas (5 Kriteria) -->
                            <dl class="mt-4 pt-4 border-t border-zinc-200/80 space-y-2 text-xs">
                                <div class="flex items-center justify-between">
                                    <dt class="text-zinc-500">Processor (<code class="font-mono">C01</code>)</dt>
                                    <dd class="font-mono tabular-nums font-medium text-zinc-900 text-right">Tier {{ $laptop->cpu_tier }}</dd>
                                </div>
                                <div class="flex items-center justify-between">
                                    <dt class="text-zinc-500">GPU (<code class="font-mono">C02</code>)</dt>
                                    <dd class="font-mono tabular-nums font-medium text-zinc-900 text-right">Tier {{ $laptop->gpu_tier }}</dd>
                                </div>
                                <div class="flex items-center justify-between">
                                    <dt class="text-zinc-500">RAM (<code class="font-mono">C03</code>)</dt>
                                    <dd class="font-mono tabular-nums font-medium text-zinc-900 text-right">{{ number_format($laptop->ram_gb, 0) }} GB</dd>
                                </div>
                                <div class="flex items-center justify-between">
                                    <dt class="text-zinc-500">Layar (<code class="font-mono">C04</code>)</dt>
                                    <dd class="font-mono tabular-nums font-medium text-zinc-900 text-right">{{ $laptop->refresh_hz }} Hz</dd>
                                </div>
                                <div class="flex items-center justify-between">
                                    <dt class="text-zinc-500">Harga (<code class="font-mono">C05</code>)</dt>
                                    <dd class="font-mono tabular-nums font-semibold text-zinc-900 text-right">Rp {{ number_format($laptop->price, 0, ',', '.') }}</dd>
                                </div>
                            </dl>
                        </div>

                        <!-- Skor Nilai MOORA + Bar Visual Skor Relatif -->
                        <div class="mt-5 pt-3.5 border-t border-zinc-200/80 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-medium text-zinc-500">Nilai MOORA ($Y_i$)</span>
                                <span class="font-mono tabular-nums text-sm font-semibold text-zinc-900 text-right">
                                    {{ number_format($item->nilai_moora, 10, '.', '') }}
                                </span>
                            </div>
                            <div class="w-full h-1.5 bg-zinc-100 rounded-full overflow-hidden" title="Skor relatif {{ $relPct }}% terhadap Peringkat #1">
                                <div class="h-full rounded-full animate-grow-bar {{ $isFirst ? 'bg-zinc-900' : 'bg-zinc-500' }}"
                                     style="width: {{ $relPct }}%"></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Segmented Tab (Alpine.js) -->
    <section aria-label="Tabel Peringkat dan Rincian Perhitungan" class="space-y-4">
        <div class="no-print flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-zinc-200/80 pb-3">
            <!-- Segmented Control -->
            <div role="tablist" aria-label="Pilihan tampilan hasil MOORA" class="inline-flex p-1 rounded-xl bg-zinc-100 border border-zinc-200/80 self-start">
                <button type="button"
                        role="tab"
                        id="tab-btn-peringkat"
                        aria-controls="tab-panel-peringkat"
                        :aria-selected="(activeTab === 'peringkat').toString()"
                        @click="activeTab = 'peringkat'"
                        :class="activeTab === 'peringkat' ? 'bg-white text-zinc-900 font-semibold shadow-[0_1px_2px_rgba(0,0,0,0.04)]' : 'text-zinc-600 hover:text-zinc-900 font-medium'"
                        class="min-h-[40px] px-4 py-2 rounded-lg text-xs inline-flex items-center gap-2 transition-all">
                    <i data-lucide="list-ordered" stroke-width="1.5" class="w-4 h-4" aria-hidden="true"></i>
                    <span>Tab 1: Peringkat Akhir (Top {{ $hasilPrediksi->count() }})</span>
                </button>

                <button type="button"
                        role="tab"
                        id="tab-btn-detail"
                        aria-controls="tab-panel-detail"
                        :aria-selected="(activeTab === 'detail').toString()"
                        @click="activeTab = 'detail'"
                        :class="activeTab === 'detail' ? 'bg-white text-zinc-900 font-semibold shadow-[0_1px_2px_rgba(0,0,0,0.04)]' : 'text-zinc-600 hover:text-zinc-900 font-medium'"
                        class="min-h-[40px] px-4 py-2 rounded-lg text-xs inline-flex items-center gap-2 transition-all">
                    <i data-lucide="table-2" stroke-width="1.5" class="w-4 h-4" aria-hidden="true"></i>
                    <span>Tab 2: Detail Perhitungan MOORA</span>
                </button>
            </div>

            <div class="text-xs text-zinc-500 font-mono tabular-nums">
                Y_i = Benefit (C01..C04) - Cost (C05)
            </div>
        </div>

        <!-- TAB 1: Peringkat Akhir -->
        <div id="tab-panel-peringkat"
             role="tabpanel"
             aria-labelledby="tab-btn-peringkat"
             x-show="activeTab === 'peringkat'"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-1"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="bg-white border border-zinc-200/80 rounded-xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">

            <div class="px-5 py-4 border-b border-zinc-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h3 class="text-sm font-semibold text-zinc-900">Tabel Top {{ $hasilPrediksi->count() }} Peringkat Akhir</h3>
                    <p class="text-xs text-zinc-500 mt-0.5">Diurutkan dari skor optimasi MOORA tertinggi ke terendah</p>
                </div>

                <!-- Bar Pencarian Cepat Sisi Klien di Tab 1 -->
                <div class="no-print w-full sm:w-64">
                    <label for="filter-table-laptop" class="sr-only">Filter laptop di tabel peringkat</label>
                    <div class="relative flex items-center">
                        <i data-lucide="search" stroke-width="1.5" class="w-4 h-4 text-zinc-400 absolute left-3 pointer-events-none" aria-hidden="true"></i>
                        <input type="search"
                               id="filter-table-laptop"
                               x-model="searchTable"
                               placeholder="Filter merek atau model..."
                               class="w-full min-h-[38px] pl-9 pr-8 py-1.5 rounded-lg border border-zinc-300 bg-white text-xs text-zinc-900 placeholder:text-zinc-400 focus:border-zinc-900 transition-colors">
                        <button type="button"
                                x-show="searchTable.length > 0"
                                x-cloak
                                @click="searchTable = ''"
                                class="absolute right-2 w-6 h-6 inline-flex items-center justify-center rounded text-zinc-400 hover:text-zinc-800"
                                aria-label="Bersihkan filter">
                            <i data-lucide="x" stroke-width="1.5" class="w-3.5 h-3.5" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-zinc-200/80 bg-zinc-50/70 text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
                            <th scope="col" class="py-3 px-4">Peringkat</th>
                            <th scope="col" class="py-3 px-4">Merek & Model</th>
                            <th scope="col" class="py-3 px-3 text-right">CPU</th>
                            <th scope="col" class="py-3 px-3 text-right">GPU</th>
                            <th scope="col" class="py-3 px-3 text-right">RAM</th>
                            <th scope="col" class="py-3 px-3 text-right">Layar</th>
                            <th scope="col" class="py-3 px-4 text-right">Harga</th>
                            <th scope="col" class="py-3 px-4 text-right">Nilai Benefit</th>
                            <th scope="col" class="py-3 px-4 text-right">Nilai Cost</th>
                            <th scope="col" class="py-3 px-5 text-right">Nilai MOORA ($Y_i$)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200/80 text-xs">
                        @foreach ($hasilPrediksi as $row)
                            @php
                                $laptop    = $row->laptop;
                                $rowSearch = strtolower($laptop->nama_lengkap . ' ' . $laptop->merek . ' ' . $laptop->id_dataset);
                                $rowPct    = $maxMoora > 0 ? max(8, min(100, round(((float) $row->nilai_moora / $maxMoora) * 100, 1))) : 100;
                            @endphp
                            <tr x-show="!searchTable || {{ Js::from($rowSearch) }}.includes(searchTable.toLowerCase())"
                                class="{{ $row->peringkat === 1 ? 'bg-zinc-50/90' : 'hover:bg-zinc-50/80' }} transition-colors">
                                <td class="py-3.5 px-4 font-mono tabular-nums whitespace-nowrap">
                                    @if ($row->peringkat === 1)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-zinc-900 text-white font-semibold">
                                            #1
                                        </span>
                                    @else
                                        <span class="font-semibold text-zinc-800 px-1.5">
                                            #{{ $row->peringkat }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold text-zinc-900">{{ $laptop->nama_lengkap }}</div>
                                    <div class="text-[11px] text-zinc-500 font-mono tabular-nums">
                                        ID #{{ $laptop->id_dataset }} · {{ $laptop->merek }} · {{ $laptop->release_year }}
                                    </div>
                                </td>
                                <td class="py-3.5 px-3 text-right font-mono tabular-nums text-zinc-800 whitespace-nowrap">
                                    Tier {{ $laptop->cpu_tier }}
                                </td>
                                <td class="py-3.5 px-3 text-right font-mono tabular-nums text-zinc-800 whitespace-nowrap">
                                    Tier {{ $laptop->gpu_tier }}
                                </td>
                                <td class="py-3.5 px-3 text-right font-mono tabular-nums whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-zinc-100 border border-zinc-200/70 text-zinc-800 font-medium">
                                        {{ number_format($laptop->ram_gb, 0) }} GB
                                    </span>
                                </td>
                                <td class="py-3.5 px-3 text-right font-mono tabular-nums whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-zinc-100 border border-zinc-200/70 text-zinc-700">
                                        {{ $laptop->refresh_hz }} Hz
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right font-mono tabular-nums font-medium text-zinc-900 whitespace-nowrap">
                                    Rp {{ number_format($laptop->price, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4 text-right font-mono tabular-nums text-emerald-700 font-medium whitespace-nowrap">
                                    {{ number_format($row->nilai_benefit, 10, '.', '') }}
                                </td>
                                <td class="py-3.5 px-4 text-right font-mono tabular-nums text-rose-700 font-medium whitespace-nowrap">
                                    {{ number_format($row->nilai_cost, 10, '.', '') }}
                                </td>
                                <td class="py-3.5 px-5 text-right font-mono tabular-nums whitespace-nowrap">
                                    <div class="font-semibold text-zinc-900">
                                        {{ number_format($row->nilai_moora, 10, '.', '') }}
                                    </div>
                                    <div class="w-24 ml-auto mt-1 h-1 bg-zinc-100 rounded-full overflow-hidden">
                                        <div class="h-full rounded-full animate-grow-bar {{ $row->peringkat === 1 ? 'bg-zinc-900' : 'bg-zinc-400' }}"
                                             style="width: {{ $rowPct }}%"></div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 2: Detail Perhitungan MOORA -->
        <div id="tab-panel-detail"
             role="tabpanel"
             aria-labelledby="tab-btn-detail"
             x-show="activeTab === 'detail'"
             x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-1"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="space-y-4">

            <div class="bg-white border border-zinc-200/80 rounded-xl p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)] space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h3 class="text-sm font-semibold text-zinc-900">Rincian Matriks Normalisasi & Terbobot</h3>
                        <p class="text-xs text-zinc-500 mt-0.5">
                            Transparansi nilai awal ($x_{ij}$), normalisasi vektor ($x_{ij}^*$), dan nilai terbobot ($v_{ij}$) per laptop
                        </p>
                    </div>

                    <!-- Filter Cepat Laptop di Tab Detail -->
                    <div class="no-print w-full sm:w-64">
                        <label for="filter-matrix-laptop" class="sr-only">Cari merek atau model laptop</label>
                        <div class="relative flex items-center">
                            <i data-lucide="search" stroke-width="1.5" class="w-4 h-4 text-zinc-400 absolute left-3 pointer-events-none" aria-hidden="true"></i>
                            <input type="search"
                                   id="filter-matrix-laptop"
                                   x-model="searchMatrix"
                                   placeholder="Filter merek / model..."
                                   class="w-full min-h-[38px] pl-9 pr-8 py-1.5 rounded-lg border border-zinc-300 bg-white text-xs text-zinc-900 placeholder:text-zinc-400 focus:border-zinc-900">
                            <button type="button"
                                    x-show="searchMatrix.length > 0"
                                    x-cloak
                                    @click="searchMatrix = ''"
                                    class="absolute right-2 w-6 h-6 inline-flex items-center justify-center rounded text-zinc-400 hover:text-zinc-800"
                                    aria-label="Bersihkan filter matriks">
                                <i data-lucide="x" stroke-width="1.5" class="w-3.5 h-3.5" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>

                @if (count($bobotEfektifList) > 0)
                    <div class="pt-3 border-t border-zinc-200/80 flex flex-wrap items-center justify-between gap-2 text-xs">
                        <span class="text-zinc-500">
                            Bobot Matriks Terbobot ($v_{ij} = w_j \cdot x_{ij}^*$):
                        </span>
                        <div class="flex flex-wrap items-center gap-2 font-mono tabular-nums">
                            @foreach ($bobotEfektifList as $bItem)
                                <span class="px-2 py-0.5 rounded bg-zinc-100 border border-zinc-200/80 text-zinc-800">
                                    {{ $bItem['kode'] }}={{ number_format($bItem['bobot'], 2, '.', '') }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Daftar Kartu / Tabel Terstruktur per Laptop -->
            <div class="space-y-4">
                @foreach ($hasilPrediksi as $row)
                    @php
                        $laptop     = $row->laptop;
                        $searchName = strtolower($laptop->nama_lengkap . ' ' . $laptop->merek . ' ' . $laptop->id_dataset);
                    @endphp
                    <div x-show="!searchMatrix || {{ Js::from($searchName) }}.includes(searchMatrix.toLowerCase())"
                         class="bg-white border border-zinc-200/80 rounded-xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">

                        <!-- Header Laptop pada Matriks Detail -->
                        <div class="px-5 py-3.5 bg-zinc-50/80 border-b border-zinc-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                            <div class="flex items-center gap-2.5">
                                <span class="font-mono tabular-nums text-xs font-semibold px-2 py-0.5 rounded bg-zinc-900 text-white">
                                    #{{ $row->peringkat }}
                                </span>
                                <span class="text-sm font-semibold text-zinc-900">
                                    {{ $laptop->nama_lengkap }}
                                </span>
                                <span class="text-xs text-zinc-500 font-mono tabular-nums">
                                    (ID #{{ $laptop->id_dataset }} · Rp {{ number_format($laptop->price, 0, ',', '.') }})
                                </span>
                            </div>

                            <div class="flex flex-wrap items-center gap-4 text-xs font-mono tabular-nums">
                                <span class="text-emerald-700">
                                    Benefit: <strong>{{ number_format($row->nilai_benefit, 10, '.', '') }}</strong>
                                </span>
                                <span class="text-rose-700">
                                    Cost: <strong>{{ number_format($row->nilai_cost, 10, '.', '') }}</strong>
                                </span>
                                <span class="text-zinc-900 font-semibold">
                                    Y_i: {{ number_format($row->nilai_moora, 10, '.', '') }}
                                </span>
                            </div>
                        </div>

                        <!-- Tabel 5 Kriteria (C01 - C05) untuk Laptop Ini -->
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-zinc-200/80 bg-white text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
                                        <th scope="col" class="py-2.5 px-5">Kode</th>
                                        <th scope="col" class="py-2.5 px-4">Nama Kriteria</th>
                                        <th scope="col" class="py-2.5 px-4">Jenis</th>
                                        <th scope="col" class="py-2.5 px-4 text-right">Bobot ($w_j$)</th>
                                        <th scope="col" class="py-2.5 px-5 text-right">Nilai Awal ($x_{ij}$)</th>
                                        <th scope="col" class="py-2.5 px-5 text-right">Nilai Normalisasi ($x_{ij}^*$)</th>
                                        <th scope="col" class="py-2.5 px-5 text-right">Nilai Terbobot ($v_{ij}$)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-zinc-200/80 text-xs">
                                    @foreach ($row->detailPerhitungan as $detail)
                                        @php
                                            $krit = $detail->kriteria;
                                            $bobotEfektif = $detail->nilai_normalisasi > 0
                                                ? round($detail->nilai_terbobot / $detail->nilai_normalisasi, 2)
                                                : ($krit->bobot ?? 0);
                                        @endphp
                                        <tr class="hover:bg-zinc-50/80 transition-colors">
                                            <td class="py-2.5 px-5 font-mono tabular-nums font-semibold text-zinc-900">
                                                {{ $krit->kode_kriteria }}
                                            </td>
                                            <td class="py-2.5 px-4 font-medium text-zinc-800">
                                                {{ $krit->nama_kriteria }}
                                            </td>
                                            <td class="py-2.5 px-4">
                                                @if ($krit->jenis === 'Benefit')
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                                                        Benefit
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-rose-50 text-rose-700 border border-rose-200/60">
                                                        Cost
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="py-2.5 px-4 text-right font-mono tabular-nums text-zinc-700">
                                                {{ number_format($bobotEfektif, 2, '.', '') }}
                                            </td>
                                            <td class="py-2.5 px-5 text-right font-mono tabular-nums text-zinc-900">
                                                @if ($krit->kode_kriteria === 'C05')
                                                    Rp {{ number_format($detail->nilai_awal, 0, ',', '.') }}
                                                @else
                                                    {{ number_format($detail->nilai_awal, 2, '.', ',') }}
                                                @endif
                                            </td>
                                            <td class="py-2.5 px-5 text-right font-mono tabular-nums text-zinc-900">
                                                {{ number_format($detail->nilai_normalisasi, 10, '.', '') }}
                                            </td>
                                            <td class="py-2.5 px-5 text-right font-mono tabular-nums font-semibold {{ $krit->jenis === 'Benefit' ? 'text-emerald-700' : 'text-rose-700' }}">
                                                {{ number_format($detail->nilai_terbobot, 10, '.', '') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Floating Toast Notification (Muncul saat Salin Ringkasan) -->
    <div x-show="copiedToast"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-3 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-3 scale-95"
         role="status"
         aria-live="polite"
         class="no-print fixed bottom-5 right-5 z-50 px-4 py-3 rounded-xl bg-zinc-900 text-white text-xs font-medium shadow-md flex items-center gap-2.5">
        <i data-lucide="check" stroke-width="1.5" class="w-4 h-4 text-emerald-400 shrink-0" aria-hidden="true"></i>
        <span>Ringkasan Top 3 berhasil disalin ke clipboard</span>
    </div>

</div>
@endsection
