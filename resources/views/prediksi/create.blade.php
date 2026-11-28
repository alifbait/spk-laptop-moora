@extends('layouts.app')

@section('title', 'Prediksi MOORA')
@section('page_title', 'Prediksi MOORA')
@section('page_subtitle', 'Atur batas anggaran dan profil prioritas untuk menghitung peringkat laptop')

@section('header_actions')
    <a href="{{ route('prediksi.index') }}"
       class="min-h-[44px] px-3.5 py-2 rounded-lg border border-zinc-200/80 bg-white hover:bg-zinc-50 hover:border-zinc-300 active:scale-[0.98] text-zinc-700 text-xs font-medium inline-flex items-center gap-1.5 transition-all">
        <i data-lucide="history" stroke-width="1.5" class="w-3.5 h-3.5" aria-hidden="true"></i>
        <span>Riwayat Prediksi</span>
    </a>
@endsection

@section('content')
@php
    $columnMap = [
        'C01' => 'cpu_tier',
        'C02' => 'gpu_tier',
        'C03' => 'ram_gb',
        'C04' => 'refresh_hz',
        'C05' => 'price',
    ];
    $sliderMin = max(6000000, (int) ceil($minPrice / 100000) * 100000);
    $sliderMax = min(80000000, (int) floor($maxPrice / 1000000) * 1000000);
@endphp

<div class="max-w-2xl mx-auto space-y-6"
     x-data="{
        batasHarga: '{{ old('batas_harga', request('batas_harga', '20000000')) }}',
        selectedProfile: '{{ old('profil', 'standar') }}',
        selectedMerek: '{{ old('merek', '') }}',
        selectedRam: '{{ old('min_ram', '') }}',
        profiles: {{ Js::from($profiles) }},
        minPrice: {{ $minPrice }},
        maxPrice: {{ $maxPrice }},
        sliderMin: {{ $sliderMin }},
        sliderMax: {{ $sliderMax }},
        isLoading: false,
        clientError: '',
        setPreset(val) {
            this.batasHarga = String(val);
            this.clientError = '';
        },
        get sliderValue() {
            const num = parseFloat(this.batasHarga);
            if (!this.batasHarga || isNaN(num)) return this.sliderMin;
            return Math.min(Math.max(num, this.sliderMin), this.sliderMax);
        },
        set sliderValue(val) {
            this.batasHarga = String(val);
            this.clientError = '';
        },
        getWeightNum(code) {
            if (this.profiles[this.selectedProfile] && this.profiles[this.selectedProfile].weights[code] !== undefined) {
                return Number(this.profiles[this.selectedProfile].weights[code]);
            }
            return 0;
        },
        getWeight(code) {
            return this.getWeightNum(code).toFixed(2);
        },
        getWeightPercent(code) {
            return Math.round(this.getWeightNum(code) * 100);
        },
        get formattedPreviewRupiah() {
            const num = parseFloat(this.batasHarga);
            if (!this.batasHarga || isNaN(num) || num <= 0) return 'Rp 0';
            return 'Rp ' + Math.round(num).toLocaleString('id-ID');
        },
        handleSubmit(e) {
            this.clientError = '';
            const num = parseFloat(this.batasHarga);
            if (!this.batasHarga || isNaN(num) || num <= 0) {
                e.preventDefault();
                this.clientError = 'Masukkan angka batas harga yang valid (lebih besar dari Rp 0).';
                return;
            }
            if (num < this.minPrice) {
                e.preventDefault();
                this.clientError = 'Harga terendah di katalog adalah Rp ' + Math.round(this.minPrice).toLocaleString('id-ID') + '. Naikkan anggaran Anda.';
                return;
            }
            this.isLoading = true;
        }
     }">

    <!-- Kartu Utama Form Input Batas Harga, Profil Kebutuhan, & Filter Opsional -->
    <section aria-label="Form Perhitungan MOORA" class="animate-fade-up bg-white border border-zinc-200/80 rounded-xl p-6 sm:p-7 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
        <div class="space-y-1 pb-5 border-b border-zinc-200/80">
            <h2 class="text-base font-semibold text-zinc-900">Filter Anggaran & Prioritas</h2>
            <p class="text-xs text-zinc-500 leading-relaxed">
                Normalisasi dihitung atas seluruh laptop yang sesuai anggaran, lalu diambil 20 peringkat tertinggi.
            </p>
        </div>

        <!-- Area Pesan Validasi / Error Server & Client (R-27) -->
        @if ($errors->any() || session('error'))
            <div role="alert" class="mt-5 p-4 rounded-xl bg-rose-50 border border-rose-200/80 text-rose-800 text-xs space-y-1">
                <div class="font-semibold flex items-center gap-2">
                    <i data-lucide="alert-circle" stroke-width="1.5" class="w-4 h-4 text-rose-700 shrink-0" aria-hidden="true"></i>
                    <span>Tidak Dapat Memproses Pencarian</span>
                </div>
                @if (session('error'))
                    <p class="pl-6">{{ session('error') }}</p>
                @endif
                @foreach ($errors->all() as $error)
                    <p class="pl-6">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div x-show="clientError"
             x-cloak
             x-transition.opacity.duration.150ms
             role="alert"
             class="mt-5 p-4 rounded-xl bg-rose-50 border border-rose-200/80 text-rose-800 text-xs space-y-1">
            <div class="font-semibold flex items-center gap-2">
                <i data-lucide="alert-triangle" stroke-width="1.5" class="w-4 h-4 text-rose-700 shrink-0" aria-hidden="true"></i>
                <span>Anggaran di Bawah Harga Minimum</span>
            </div>
            <p class="pl-6" x-text="clientError"></p>
        </div>

        <form action="{{ route('prediksi.store') }}" method="POST" @submit="handleSubmit($event)" class="mt-5 space-y-6" novalidate>
            @csrf

            <!-- 1. Input Batas Harga (Rupiah) + Slider Dua Arah + Quick Chips -->
            <div class="space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <label for="batas_harga" class="block text-xs font-semibold uppercase tracking-wider text-zinc-700">
                        Batas Harga Maksimal
                    </label>
                    <span class="text-xs font-mono tabular-nums font-semibold text-zinc-900 bg-zinc-100 px-2.5 py-0.5 rounded-md border border-zinc-200/70"
                          x-text="formattedPreviewRupiah"></span>
                </div>

                <div class="relative flex items-center">
                    <span class="absolute left-4 text-sm font-mono font-semibold text-zinc-500 pointer-events-none select-none">
                        Rp
                    </span>
                    <input type="number"
                           id="batas_harga"
                           name="batas_harga"
                           step="500000"
                           min="0"
                           x-model="batasHarga"
                           @input="clientError = ''"
                           placeholder="20000000"
                           required
                           aria-describedby="batas-harga-live-preview batas-harga-helper"
                           class="w-full min-h-[48px] pl-12 pr-4 py-3 rounded-lg border border-zinc-300 bg-white text-zinc-900 font-mono text-lg tabular-nums placeholder:text-zinc-400 hover:border-zinc-400 focus:border-zinc-900 transition-colors">
                </div>

                <!-- Live Preview Format Rupiah di Bawah Input -->
                <div id="batas-harga-live-preview" class="flex items-center justify-between text-xs text-zinc-500 px-1">
                    <span>
                        Terbaca: <strong class="font-mono tabular-nums text-zinc-900" x-text="formattedPreviewRupiah">Rp 0</strong>
                    </span>
                    <span x-show="batasHarga && parseFloat(batasHarga) >= minPrice" x-cloak class="text-emerald-700 font-medium">
                        Anggaran valid
                    </span>
                </div>

                <!-- Slider Anggaran Interaktif (Sinkron Dua Arah) -->
                <div class="pt-1 pb-1 px-1 space-y-1.5">
                    <div class="flex items-center justify-between text-[11px] text-zinc-500">
                        <label for="slider_batas_harga" class="font-medium">Geser cepat rentang umum</label>
                        <span class="font-mono tabular-nums">Rp {{ number_format($sliderMin / 1000000, 0) }} Jt s/d Rp {{ number_format($sliderMax / 1000000, 0) }} Jt</span>
                    </div>
                    <input type="range"
                           id="slider_batas_harga"
                           :min="sliderMin"
                           :max="sliderMax"
                           step="500000"
                           x-model="sliderValue"
                           aria-label="Slider batas harga maksimal"
                           class="w-full moora-slider">
                </div>

                <!-- Quick Budget Chips -->
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs text-zinc-500">Pilih cepat:</span>
                    @foreach ([10000000 => '10 Jt', 15000000 => '15 Jt', 20000000 => '20 Jt', 30000000 => '30 Jt', 50000000 => '50 Jt'] as $val => $label)
                        <button type="button"
                                @click="setPreset({{ $val }})"
                                :class="parseInt(batasHarga) === {{ $val }}
                                    ? 'bg-zinc-900 text-white border-zinc-900 font-semibold'
                                    : 'bg-white text-zinc-700 border-zinc-200/80 hover:bg-zinc-100 hover:border-zinc-300'"
                                class="min-h-[36px] px-3 py-1 rounded-lg border text-xs font-mono tabular-nums active:scale-[0.98] transition-all">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                <!-- Helper Text Rentang Harga Dataset -->
                <div id="batas-harga-helper" class="p-3 rounded-lg bg-zinc-50 border border-zinc-200/70 text-xs text-zinc-600 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <i data-lucide="info" stroke-width="1.5" class="w-4 h-4 text-zinc-500 shrink-0" aria-hidden="true"></i>
                        <span>Rentang harga katalog:</span>
                    </div>
                    <div class="font-mono tabular-nums font-semibold text-zinc-900">
                        Rp {{ number_format($minPrice, 0, ',', '.') }} s/d Rp {{ number_format($maxPrice, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            <!-- 2. Pilihan Profil Kebutuhan (4 Kartu Interaktif) -->
            <div class="space-y-2.5 pt-3 border-t border-zinc-200/80">
                <div class="flex items-center justify-between">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-700">
                        Profil Prioritas Kebutuhan
                    </label>
                    <span class="text-[11px] font-mono tabular-nums text-zinc-500">Total Bobot = 1.00</span>
                </div>

                <input type="hidden" name="profil" :value="selectedProfile">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" role="radiogroup" aria-label="Pilih Profil Kebutuhan">
                    @foreach ($profiles as $key => $prof)
                        <button type="button"
                                role="radio"
                                :aria-checked="(selectedProfile === '{{ $key }}').toString()"
                                @click="selectedProfile = '{{ $key }}'"
                                :class="selectedProfile === '{{ $key }}'
                                    ? 'border-2 border-zinc-900 bg-zinc-50/90 shadow-xs'
                                    : 'border border-zinc-200/80 bg-white hover:bg-zinc-50/60 hover:border-zinc-300 hover:-translate-y-0.5'"
                                class="text-left rounded-xl p-4 transition-all duration-200 active:scale-[0.99] flex flex-col justify-between gap-3">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-2.5">
                                    <div :class="selectedProfile === '{{ $key }}' ? 'bg-zinc-900 text-white' : 'bg-zinc-100 text-zinc-700'"
                                         class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 transition-colors">
                                        <i data-lucide="{{ $prof['icon'] }}" stroke-width="1.5" class="w-4 h-4" aria-hidden="true"></i>
                                    </div>
                                    <div class="text-xs font-semibold text-zinc-900 leading-snug">
                                        {{ $prof['label'] }}
                                    </div>
                                </div>
                                <span x-show="selectedProfile === '{{ $key }}'"
                                      class="px-2 py-0.5 rounded bg-zinc-900 text-white text-[10px] font-mono font-medium shrink-0">
                                    Dipilih
                                </span>
                            </div>

                            <p class="text-[11px] text-zinc-500 leading-relaxed">
                                {{ $prof['subtitle'] }}
                            </p>

                            <div class="pt-2 border-t border-zinc-200/70 flex items-center justify-between text-[11px] font-mono tabular-nums text-zinc-600">
                                <span>C01:{{ number_format($prof['weights']['C01'], 2) }}</span>
                                <span>C02:{{ number_format($prof['weights']['C02'], 2) }}</span>
                                <span>C03:{{ number_format($prof['weights']['C03'], 2) }}</span>
                                <span>C04:{{ number_format($prof['weights']['C04'], 2) }}</span>
                                <span>C05:{{ number_format($prof['weights']['C05'], 2) }}</span>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- 3. Filter Opsional (Merek & Minimal RAM) -->
            <div class="space-y-3 pt-3 border-t border-zinc-200/80">
                <div class="flex items-center justify-between">
                    <span class="block text-xs font-semibold uppercase tracking-wider text-zinc-700">
                        Filter Tambahan (Opsional)
                    </span>
                    <span class="text-[11px] text-zinc-500">Boleh dikosongkan</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Filter Merek -->
                    <div class="space-y-1.5">
                        <label for="merek" class="block text-xs font-medium text-zinc-700">
                            Merek Laptop
                        </label>
                        <select id="merek"
                                name="merek"
                                x-model="selectedMerek"
                                class="w-full min-h-[44px] px-3.5 py-2 rounded-lg border border-zinc-300 bg-white text-xs text-zinc-900 hover:border-zinc-400 focus:border-zinc-900 transition-colors">
                            <option value="">Semua Merek ({{ count($daftarMerek) }} Merek)</option>
                            @foreach ($daftarMerek as $merekItem)
                                <option value="{{ $merekItem }}">{{ $merekItem }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filter Minimal RAM -->
                    <div class="space-y-1.5">
                        <label for="min_ram" class="block text-xs font-medium text-zinc-700">
                            Minimal RAM
                        </label>
                        <select id="min_ram"
                                name="min_ram"
                                x-model="selectedRam"
                                class="w-full min-h-[44px] px-3.5 py-2 rounded-lg border border-zinc-300 bg-white text-xs text-zinc-900 font-mono tabular-nums hover:border-zinc-400 focus:border-zinc-900 transition-colors">
                            <option value="">Semua Kapasitas RAM</option>
                            @foreach ($opsiRam as $ram)
                                <option value="{{ $ram }}">Minimal {{ $ram }} GB</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Tombol Submit dengan State Loading Alpine.js -->
            <div class="pt-2">
                <button type="submit"
                        :disabled="isLoading"
                        class="w-full min-h-[48px] px-5 py-3 rounded-lg bg-[#18181B] hover:bg-[#27272A] active:scale-[0.98] disabled:opacity-60 text-white text-sm font-medium inline-flex items-center justify-center gap-2.5 transition-all">
                    <template x-if="!isLoading">
                        <span class="inline-flex items-center gap-2">
                            <i data-lucide="calculator" stroke-width="1.5" class="w-4 h-4" aria-hidden="true"></i>
                            <span>Hitung Rekomendasi MOORA</span>
                        </span>
                    </template>
                    <template x-if="isLoading">
                        <span class="inline-flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            <span>Menghitung Skor MOORA...</span>
                        </span>
                    </template>
                </button>
            </div>
        </form>
    </section>

    <!-- Pratinjau Dinamis 5 Kriteria & Animated Horizontal Progress Bar -->
    <section aria-label="Pratinjau Bobot Kriteria MOORA" class="animate-fade-up delay-100 bg-white border border-zinc-200/80 rounded-xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
        <div class="px-5 py-4 border-b border-zinc-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h3 class="text-sm font-semibold text-zinc-900">
                    Komposisi Bobot: <span class="text-zinc-700" x-text="profiles[selectedProfile] ? profiles[selectedProfile].label : 'Standar'"></span>
                </h3>
                <p class="text-xs text-zinc-500 mt-0.5">Visualisasi porsi bobot kriteria yang aktif saat ini</p>
            </div>
            <span class="font-mono tabular-nums text-xs font-medium px-2.5 py-1 rounded-md bg-zinc-100 text-zinc-800 border border-zinc-200/60 self-start sm:self-auto">
                100% (1.00)
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-zinc-200/80 bg-zinc-50/70 text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
                        <th scope="col" class="py-2.5 px-4">Kode</th>
                        <th scope="col" class="py-2.5 px-4">Kriteria</th>
                        <th scope="col" class="py-2.5 px-4">Jenis</th>
                        <th scope="col" class="py-2.5 px-4 w-48">Porsi Visual</th>
                        <th scope="col" class="py-2.5 px-4 text-right">Bobot</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200/80 text-xs">
                    @foreach ($kriteria as $k)
                        <tr class="hover:bg-zinc-50/70 transition-colors">
                            <td class="py-3 px-4 font-mono tabular-nums font-semibold text-zinc-900">{{ $k->kode_kriteria }}</td>
                            <td class="py-3 px-4">
                                <div class="font-medium text-zinc-900">{{ $k->nama_kriteria }}</div>
                                <div class="text-[11px] font-mono text-zinc-500">{{ $columnMap[$k->kode_kriteria] ?? '-' }}</div>
                            </td>
                            <td class="py-3 px-4">
                                @if ($k->jenis === 'Benefit')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                                        Benefit
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-medium bg-rose-50 text-rose-700 border border-rose-200/60">
                                        Cost
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <div class="w-full bg-zinc-100 h-2 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full transition-all duration-300 ease-out {{ $k->jenis === 'Benefit' ? 'bg-zinc-900' : 'bg-rose-600' }}"
                                         :style="'width: ' + (getWeightPercent('{{ $k->kode_kriteria }}') * 2) + '%'"></div>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-right font-mono tabular-nums font-semibold text-zinc-900">
                                <span x-text="getWeight('{{ $k->kode_kriteria }}')">{{ number_format($k->bobot, 2, '.', '') }}</span>
                                <span class="text-zinc-500 font-normal ml-0.5" x-text="'(' + getWeightPercent('{{ $k->kode_kriteria }}') + '%)'"></span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

</div>
@endsection
