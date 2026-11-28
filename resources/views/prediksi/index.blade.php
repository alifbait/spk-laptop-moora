@extends('layouts.app')

@section('title', 'Riwayat & Hasil Prediksi')
@section('page_title', 'Riwayat & Hasil Prediksi')
@section('page_subtitle', 'Arsip pencarian rekomendasi laptop yang tersimpan')

@section('header_actions')
    <a href="{{ route('prediksi.create') }}"
       class="min-h-[44px] px-4 py-2 rounded-lg bg-[#18181B] hover:bg-[#27272A] active:scale-[0.98] text-white text-sm font-medium inline-flex items-center gap-2 transition-all">
        <i data-lucide="plus" stroke-width="1.5" class="w-4 h-4" aria-hidden="true"></i>
        <span>Prediksi Baru</span>
    </a>
@endsection

@section('content')
<div class="space-y-6"
     x-data="{
        deleteModalOpen: false,
        targetId: null,
        targetHarga: '',
        toastMessage: {{ Js::from(session('success', '')) }},
        openDeleteModal(id, hargaFormatted) {
            this.targetId = id;
            this.targetHarga = hargaFormatted;
            this.deleteModalOpen = true;
        },
        closeDeleteModal() {
            this.deleteModalOpen = false;
            this.targetId = null;
            this.targetHarga = '';
        }
     }"
     @keydown.window.escape="closeDeleteModal()">

    <!-- Notifikasi Sukses / Feedback Aksi -->
    <div x-show="toastMessage"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-1"
         role="status"
         class="p-4 rounded-xl bg-emerald-50 border border-emerald-200/80 text-emerald-800 text-xs flex items-center justify-between gap-3">
        <div class="flex items-center gap-2.5">
            <i data-lucide="check-circle-2" stroke-width="1.5" class="w-4 h-4 text-emerald-700 shrink-0" aria-hidden="true"></i>
            <span class="font-medium" x-text="toastMessage"></span>
        </div>
        <button type="button"
                @click="toastMessage = ''"
                class="min-w-[36px] min-h-[36px] inline-flex items-center justify-center rounded-lg text-emerald-700 hover:bg-emerald-100 active:scale-[0.98] transition-all"
                aria-label="Tutup pesan">
            <i data-lucide="x" stroke-width="1.5" class="w-4 h-4" aria-hidden="true"></i>
        </button>
    </div>

    <!-- Tabel Daftar Riwayat Prediksi -->
    <section aria-label="Daftar Seluruh Riwayat Prediksi" class="animate-fade-up bg-white border border-zinc-200/80 rounded-xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
        <div class="px-5 py-4 border-b border-zinc-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="text-sm font-semibold text-zinc-900">Daftar Sesi Pencarian</h2>
                <p class="text-xs text-zinc-500 mt-0.5">Rekapitulasi batas anggaran dan rekomendasi peringkat pertama</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 rounded-md bg-zinc-100 border border-zinc-200/60 text-xs font-mono tabular-nums font-medium text-zinc-800">
                    {{ number_format($riwayat->total(), 0, ',', '.') }} Sesi
                </span>
            </div>
        </div>

        @if ($riwayat->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-zinc-200/80 bg-zinc-50/70 text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
                            <th scope="col" class="py-3 px-5">No / ID</th>
                            <th scope="col" class="py-3 px-5">Tanggal</th>
                            <th scope="col" class="py-3 px-5 text-right">Batas Harga</th>
                            <th scope="col" class="py-3 px-5 text-right">Kandidat</th>
                            <th scope="col" class="py-3 px-5">Peringkat #1</th>
                            <th scope="col" class="py-3 px-5 text-right">Nilai MOORA #1</th>
                            <th scope="col" class="py-3 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200/80 text-sm">
                        @foreach ($riwayat as $index => $item)
                            @php
                                $topHasil  = $item->topHasil;
                                $topLaptop = $topHasil?->laptop;
                                $hargaFmt  = 'Rp ' . number_format($item->batas_harga, 0, ',', '.');
                            @endphp
                            <tr class="hover:bg-zinc-50/80 transition-colors">
                                <td class="py-3.5 px-5 font-mono tabular-nums whitespace-nowrap">
                                    <span class="font-semibold text-zinc-900">{{ $riwayat->firstItem() + $index }}.</span>
                                    <span class="ml-1 text-xs text-zinc-500">#{{ $item->id_prediksi }}</span>
                                </td>
                                <td class="py-3.5 px-5 whitespace-nowrap text-zinc-900 font-medium">
                                    {{ $item->tanggal_prediksi }}
                                </td>
                                <td class="py-3.5 px-5 text-right font-mono tabular-nums font-semibold text-zinc-900 whitespace-nowrap">
                                    {{ $hargaFmt }}
                                </td>
                                <td class="py-3.5 px-5 text-right font-mono tabular-nums text-zinc-700 whitespace-nowrap">
                                    Top {{ $item->hasil_prediksi_count }}
                                </td>
                                <td class="py-3.5 px-5">
                                    @if ($topLaptop)
                                        <div class="font-medium text-zinc-900">{{ $topLaptop->nama_lengkap }}</div>
                                        <div class="text-xs text-zinc-500 font-mono tabular-nums">
                                            Rp {{ number_format($topLaptop->price, 0, ',', '.') }}
                                        </div>
                                    @else
                                        <span class="text-xs text-zinc-500">-</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-5 text-right font-mono tabular-nums font-semibold text-zinc-900 whitespace-nowrap">
                                    {{ $topHasil ? number_format($topHasil->nilai_moora, 8, '.', '') : '0.00000000' }}
                                </td>
                                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <a href="{{ route('prediksi.show', $item->id_prediksi) }}"
                                           class="min-h-[44px] px-3.5 py-2 rounded-lg border border-zinc-200/80 bg-white hover:bg-zinc-100 hover:border-zinc-300 active:scale-[0.98] text-xs font-medium text-zinc-900 inline-flex items-center gap-1.5 transition-all">
                                            <span>Lihat Detail</span>
                                        </a>
                                        <button type="button"
                                                @click="openDeleteModal({{ $item->id_prediksi }}, '{{ $hargaFmt }}')"
                                                class="min-h-[44px] px-3.5 py-2 rounded-lg border border-rose-200/80 bg-rose-50/60 hover:bg-rose-100 active:scale-[0.98] text-xs font-medium text-rose-700 inline-flex items-center gap-1.5 transition-all"
                                                aria-label="Hapus riwayat prediksi #{{ $item->id_prediksi }}">
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($riwayat->hasPages())
                <div class="px-5 py-4 border-t border-zinc-200/80 bg-zinc-50/40 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="text-xs text-zinc-500">
                        Menampilkan
                        <span class="font-mono tabular-nums font-semibold text-zinc-900">{{ $riwayat->firstItem() }}</span>
                        s/d
                        <span class="font-mono tabular-nums font-semibold text-zinc-900">{{ $riwayat->lastItem() }}</span>
                        dari
                        <span class="font-mono tabular-nums font-semibold text-zinc-900">{{ $riwayat->total() }}</span>
                        sesi
                    </div>

                    <nav role="navigation" aria-label="Navigasi Halaman Riwayat" class="flex items-center gap-1.5">
                        @if ($riwayat->onFirstPage())
                            <span aria-disabled="true" class="min-h-[40px] px-3 py-2 rounded-lg border border-zinc-200/70 bg-zinc-100 text-zinc-400 text-xs font-medium inline-flex items-center gap-1">
                                <i data-lucide="chevron-left" stroke-width="1.5" class="w-3.5 h-3.5" aria-hidden="true"></i>
                                <span>Sebelumnya</span>
                            </span>
                        @else
                            <a href="{{ $riwayat->previousPageUrl() }}" class="min-h-[40px] px-3 py-2 rounded-lg border border-zinc-200/80 bg-white hover:bg-zinc-100 active:scale-[0.98] text-zinc-800 text-xs font-medium inline-flex items-center gap-1 transition-all">
                                <i data-lucide="chevron-left" stroke-width="1.5" class="w-3.5 h-3.5" aria-hidden="true"></i>
                                <span>Sebelumnya</span>
                            </a>
                        @endif

                        @if ($riwayat->hasMorePages())
                            <a href="{{ $riwayat->nextPageUrl() }}" class="min-h-[40px] px-3 py-2 rounded-lg border border-zinc-200/80 bg-white hover:bg-zinc-100 active:scale-[0.98] text-zinc-800 text-xs font-medium inline-flex items-center gap-1 transition-all">
                                <span>Berikutnya</span>
                                <i data-lucide="chevron-right" stroke-width="1.5" class="w-3.5 h-3.5" aria-hidden="true"></i>
                            </a>
                        @else
                            <span aria-disabled="true" class="min-h-[40px] px-3 py-2 rounded-lg border border-zinc-200/70 bg-zinc-100 text-zinc-400 text-xs font-medium inline-flex items-center gap-1">
                                <span>Berikutnya</span>
                                <i data-lucide="chevron-right" stroke-width="1.5" class="w-3.5 h-3.5" aria-hidden="true"></i>
                            </span>
                        @endif
                    </nav>
                </div>
            @endif
        @else
            <!-- Empty State Rapi Jika Riwayat Kosong (R-27) -->
            <div class="p-12 text-center space-y-3">
                <div class="w-11 h-11 rounded-xl bg-zinc-100 border border-zinc-200/80 mx-auto flex items-center justify-center text-zinc-600">
                    <i data-lucide="folder-open" stroke-width="1.5" class="w-5 h-5" aria-hidden="true"></i>
                </div>
                <div class="space-y-1">
                    <h3 class="text-sm font-semibold text-zinc-900">Riwayat Prediksi Kosong</h3>
                    <p class="text-xs text-zinc-500 max-w-md mx-auto leading-relaxed">
                        Belum ada sesi perhitungan yang tersimpan. Mulai pencarian baru untuk melihat peringkat laptop.
                    </p>
                </div>
                <div class="pt-2">
                    <a href="{{ route('prediksi.create') }}"
                       class="min-h-[44px] px-4 py-2.5 rounded-lg bg-[#18181B] hover:bg-[#27272A] active:scale-[0.98] text-white text-xs font-medium inline-flex items-center gap-2 transition-all">
                        <span>Mulai Prediksi Baru</span>
                    </a>
                </div>
            </div>
        @endif
    </section>

    <!-- Modal Konfirmasi Hapus Minimalis (Alpine.js dengan x-transition) -->
    <div x-show="deleteModalOpen"
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         role="dialog"
         aria-modal="true"
         aria-labelledby="modal-delete-title">

        <!-- Backdrop -->
        <div x-show="deleteModalOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="closeDeleteModal()"
             class="fixed inset-0 bg-zinc-900/40 backdrop-blur-[1px]"
             aria-hidden="true"></div>

        <!-- Dialog Box -->
        <div x-show="deleteModalOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95 translate-y-2"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-2"
             class="relative z-10 w-full max-w-md bg-white border border-zinc-200/80 rounded-xl p-6 shadow-sm space-y-5">
            <div class="flex items-start gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-rose-50 border border-rose-200/60 text-rose-700 flex items-center justify-center shrink-0">
                    <i data-lucide="trash-2" stroke-width="1.5" class="w-5 h-5" aria-hidden="true"></i>
                </div>
                <div class="space-y-1">
                    <h3 id="modal-delete-title" class="text-base font-semibold text-zinc-900">
                        Hapus Riwayat Prediksi?
                    </h3>
                    <p class="text-xs text-zinc-500 leading-relaxed">
                        Sesi pencarian
                        <span class="font-mono font-semibold text-zinc-900" x-text="targetId ? '#' + targetId : ''"></span>
                        (Anggaran: <span class="font-mono font-semibold text-zinc-900" x-text="targetHarga"></span>)
                        beserta data peringkatnya akan dihapus permanen.
                    </p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-2 border-t border-zinc-200/80">
                <button type="button"
                        @click="closeDeleteModal()"
                        class="min-h-[44px] px-4 py-2 rounded-lg border border-zinc-200/80 bg-white hover:bg-zinc-50 active:scale-[0.98] text-xs font-medium text-zinc-700 transition-all">
                    Batal
                </button>

                <form :action="targetId ? '{{ url('/prediksi') }}/' + targetId : '#'" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="min-h-[44px] px-4 py-2 rounded-lg bg-rose-700 hover:bg-rose-800 active:scale-[0.98] text-xs font-medium text-white transition-all">
                        Ya, Hapus Permanen
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
