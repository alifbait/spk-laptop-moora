# Blueprint & Spesifikasi Teknis: Web SPK Rekomendasi Laptop (Metode MOORA)

> **Catatan untuk AI Agent (Antigravity):**
> Dokumen ini adalah *Single Source of Truth* untuk pengembangan aplikasi web **Sistem Pendukung Keputusan (SPK) Pemilihan Laptop menggunakan Metode MOORA** berbasis Laravel. Patuhi seluruh arsitektur database, aturan bisnis, logika perhitungan, dan standar desain UI/UX di bawah ini secara konsisten pada setiap perubahan kode.

---

## 1. Ringkasan Proyek & Tech Stack

* **Tujuan Aplikasi:** Membantu pengguna menemukan rekomendasi laptop terbaik berdasarkan batas harga maksimal menggunakan perhitungan metode MOORA (*Multi-Objective Optimization on the basis of Ratio Analysis*), lengkap dengan transparansi detail perhitungan dan fitur riwayat.
* **Backend:** Laravel (PHP 8.2+) + MySQL (`spk_laptop_moora`).
* **Frontend:** Laravel Blade + Tailwind CSS + Alpine.js + Lucide Icons (`stroke-width="1.5"`).
* **Akses & Autentikasi:** **TANPA LOGIN** dan **TANPA ROLE ADMIN**. Aplikasi 100% langsung terbuka untuk *end-user* agar konsisten dengan 5 tabel pada rancangan ERD/PDM.

---

## 2. Arsitektur Database (`spk_laptop_moora`)

Database terdiri dari tepat **5 tabel** tanpa kolom `created_at` dan `updated_at`.

### Daftar Tabel & Struktur Utama

1. **`laptop`** *(Master Data — Read-Only di Web)*
   * `id_laptop` (`INT`, PK, AI)
   * `id_dataset` (`INT`, Unique, Nullable)
   * `merek` (`VARCHAR(100)`)
   * `model` (`VARCHAR(150)`)
   * `release_year` (`YEAR(4)`, Nullable)
   * `cpu_tier` (`TINYINT(4)`, Nullable)
   * `gpu_tier` (`TINYINT(4)`, Nullable)
   * `ram_gb` (`DECIMAL(8,2)`, Nullable)
   * `refresh_hz` (`INT(11)`, Nullable)
   * `price` (`DECIMAL(12,2)`)

2. **`kriteria`** *(Master Data — Read-Only di Web)*
   * `id_kriteria` (`INT`, PK, AI)
   * `kode_kriteria` (`VARCHAR(10)`, Unique)
   * `nama_kriteria` (`VARCHAR(100)`)
   * `bobot` (`DECIMAL(5,2)`)
   * `jenis` (`ENUM('Benefit', 'Cost')`)

3. **`prediksi`** *(Transaksi — Create, Read, Delete)*
   * `id_prediksi` (`INT`, PK, AI)
   * `batas_harga` (`DECIMAL(12,2)`)
   * `tanggal_prediksi` (`DATETIME`, Default `CURRENT_TIMESTAMP`)

4. **`hasil_prediksi`** *(Transaksi — Cascade Delete dari `prediksi`)*
   * `id_hasil` (`INT`, PK, AI)
   * `id_prediksi` (`INT`, FK -> `prediksi.id_prediksi`, `ON DELETE CASCADE`)
   * `id_laptop` (`INT`, FK -> `laptop.id_laptop`)
   * `nilai_benefit` (`DECIMAL(18,10)`)
   * `nilai_cost` (`DECIMAL(18,10)`)
   * `nilai_moora` (`DECIMAL(18,10)`)
   * `peringkat` (`INT(11)`)
   * *Unique Key:* `(id_prediksi, id_laptop)`

5. **`detail_perhitungan`** *(Transaksi — Cascade Delete dari `hasil_prediksi`)*
   * `id_detail` (`INT`, PK, AI)
   * `id_hasil` (`INT`, FK -> `hasil_prediksi.id_hasil`, `ON DELETE CASCADE`)
   * `id_kriteria` (`INT`, FK -> `kriteria.id_kriteria`)
   * `nilai_awal` (`DECIMAL(18,6)`)
   * `nilai_normalisasi` (`DECIMAL(18,10)`)
   * `nilai_terbobot` (`DECIMAL(18,10)`)
   * *Unique Key:* `(id_hasil, id_kriteria)`

### Aturan Wajib Model Eloquent
Setiap Model (`Laptop`, `Kriteria`, `Prediksi`, `HasilPrediksi`, `DetailPerhitungan`) **wajib** mendefinisikan:
* `protected $table = '...';` (nama tabel singular sesuai SQL)
* `protected $primaryKey = 'id_...';` (primary key kustom)
* `public $timestamps = false;`
* Relasi Eloquent lengkap (`hasMany` dan `belongsTo`) antar 5 model.

### Kebijakan Data & Satuan Harga
* **Data Terkunci (*Read-Only*):** Jangan membuat form CRUD (Tambah/Edit/Hapus) maupun fitur upload CSV pada web untuk tabel `laptop` dan `kriteria`. Hal ini bertujuan menjaga validitas matematis normalisasi MOORA dari data ekstrem/asal-asalan. Pengisian dataset dilakukan via Laravel Seeder atau import phpMyAdmin.
* **Satuan Harga:** Jangan menuliskan simbol mata uang spesifik (seperti `Rp` atau `$`) secara paksa karena satuan mata uang dataset (*Computer Prices 2025*) belum diverifikasi. Tampilkan format angka bersih dengan keterangan rentang harga termurah hingga termahal dari dataset sebagai panduan input.

---

## 3. Spesifikasi Logika Perhitungan MOORA

Seluruh proses perhitungan wajib dipisahkan ke dalam Service Class khusus: **`app/Services/MooraService.php`**. Jangan meletakkan logika matematika di dalam Controller.

### Pemetaan Kriteria & Bobot (Acuan Jurnal: Total Bobot = 1.00)

| Kode | Nama Kriteria | Kolom Tabel `laptop` | Bobot ($w_j$) | Jenis |
| :--- | :--- | :--- | :---: | :--- |
| `C01` | Processor | `cpu_tier` | `0.30` | Benefit |
| `C02` | GPU | `gpu_tier` | `0.25` | Benefit |
| `C03` | RAM | `ram_gb` | `0.10` | Benefit |
| `C04` | Layar | `refresh_hz` | `0.10` | Benefit |
| `C05` | Harga | `price` | `0.25` | Cost |

### Langkah Algoritma di `MooraService`
1. **Filter Alternatif:** Ambil semua laptop dengan kondisi `price <= $batasHarga` dan pastikan tidak ada kolom kriteria yang bernilai `NULL`.
2. **Validasi Kosong:** Jika hasil filter kosong (0 laptop), kembalikan error validasi yang ramah ke pengguna dan **jangan** membuat baris baru di tabel `prediksi`.
3. **Hitung Pembagi Normalisasi:** Untuk setiap kriteria $j$, hitung penyebut akar kuadrat dari seluruh alternatif $m$ yang lolos filter:
   $$D_j = \sqrt{\sum_{i=1}^{m} x_{ij}^2}$$
   *(Proteksi Division by Zero: jika $D_j = 0$, maka nilai normalisasi diset `0`).*
4. **Matriks Normalisasi ($x_{ij}^*$):**
   $$x_{ij}^* = \frac{x_{ij}}{\sqrt{\sum_{i=1}^{m} x_{ij}^2}}$$
5. **Matriks Terbobot ($v_{ij}$):**
   $$v_{ij} = w_j \cdot x_{ij}^*$$
6. **Optimasi Nilai MOORA ($Y_i$):**
   * `nilai_benefit`: jumlah $v_{ij}$ untuk kriteria bertipe `Benefit` (`C01` sampai `C04`).
   * `nilai_cost`: jumlah $v_{ij}$ untuk kriteria bertipe `Cost` (`C05`).
   * `nilai_moora`:
   $$Y_i = \sum_{j \in \text{Benefit}} w_j x_{ij}^* - \sum_{j \in \text{Cost}} w_j x_{ij}^*$$
7. **Pemeringkatan:** Urutkan seluruh alternatif berdasarkan `nilai_moora` dari terbesar ke terkecil (descending) untuk menetapkan `peringkat` (`1, 2, 3, ...`).
8. **Penyimpanan Transaksional & Performa:**
   * Bungkus seluruh proses simpan (`prediksi`, `hasil_prediksi`, `detail_perhitungan`) dalam `DB::transaction()`.
   * Gunakan **bulk insert** (`array_chunk` per 500 baris dengan `DetailPerhitungan::insert(...)`) saat menyimpan ke `detail_perhitungan` agar tidak lambat atau *timeout* ketika jumlah laptop yang lolos filter banyak.

---

## 4. Daftar 5 Fitur & Struktur Halaman

Navigasi utama menggunakan *sidebar* kiri ramping (`240px`) dengan tepat 5 menu:

1. **Dashboard (`/`)**
   * 4 kartu statistik ringkas: Total Data Laptop, Total Kriteria, Total Riwayat Prediksi, dan Rentang Harga Dataset (Min - Max).
   * Tombol CTA utama: **"Mulai Prediksi Baru"**.
   * Tabel ringkas 5 riwayat prediksi terbaru lengkap dengan tombol lihat detail.

2. **Prediksi MOORA (`/prediksi`)**
   * Form input `batas_harga` berdesain bersih di tengah (*centered card*).
   * Menampilkan *helper text* rentang harga termurah dan termahal dari tabel `laptop`.
   * Saat disubmit, menjalankan `MooraService` dan otomatis redirect ke halaman detail hasil (`/riwayat/{id_prediksi}`).

3. **Riwayat & Hasil (`/riwayat` dan `/riwayat/{id_prediksi}`)**
   * **Halaman Daftar Riwayat:** Tabel seluruh sesi prediksi (Tanggal, Batas Harga, Jumlah Alternatif Dievaluasi, Peringkat 1, Aksi: *Lihat Hasil* & *Hapus*). Dilengkapi modal konfirmasi (Alpine.js) sebelum menghapus.
   * **Halaman Detail Hasil:**
     * **Podium Top 3 Rekomendasi:** 3 kartu khusus untuk Peringkat 1, 2, dan 3 (Peringkat 1 diberi *border* aksen dan badge "Rekomendasi Terbaik").
     * **Segmented Tab (Alpine.js):**
       * *Tab 1 — Peringkat Akhir:* Tabel peringkat laptop lengkap (spesifikasi, `nilai_benefit`, `nilai_cost`, `nilai_moora`).
       * *Tab 2 — Detail Perhitungan MOORA:* Menampilkan matriks `nilai_awal`, `nilai_normalisasi`, dan `nilai_terbobot` per kriteria (`C01`–`C05`) dari tabel `detail_perhitungan` untuk verifikasi angka terhadap Excel.

4. **Data Laptop (`/laptop`)** *(Read-Only)*
   * Tabel seluruh data alternatif laptop dari dataset.
   * Dilengkapi fitur pencarian (*search* berdasarkan merek/model) dan *pagination*.

5. **Data Kriteria (`/kriteria`)** *(Read-Only)*
   * Tabel 5 kriteria (`C01`–`C05`), bobot, jenis (`Benefit`/`Cost`), serta kartu informasi ringkas yang menjelaskan rumus normalisasi dan optimasi MOORA.

---

## 5. Panduan Desain UI/UX (Modern Minimalis Premium)

Gaya visual mengacu pada estetika **Linear / Vercel / Stripe Dashboard** (*Clean Light Mode*): ruang kosong lega, garis tipis (*hairline borders*), kontras tajam tapi tenang, tanpa bayangan tebal (*no heavy drop-shadow*), dan tanpa gradasi berlebihan.

### Palet Warna
* **Background Utama:** `#FAFAFA` (Off-white / Alabaster)
* **Surface (Kartu, Sidebar, Tabel):** `#FFFFFF` (Putih Murni)
* **Border / Divider:** `#E5E7EB` (`1px solid`)
* **Teks Utama:** `#18181B` (Zinc 900)
* **Teks Sekunder / Label:** `#71717A` (Zinc 500)
* **Aksen Utama (Tombol Utama / Highlight):** `#18181B` (Hitam Pekat) dengan hover `#27272A` (atau `#4F46E5` Indigo gelap untuk aksen sekunder)
* **Badge Status (*Soft Tint*):**
  * `Benefit`: Background `#ECFDF5`, Teks `#047857`, Border `#A7F3D0`
  * `Cost`: Background `#FFF1F2`, Teks `#BE123C`, Border `#FECDD3`

### Tipografi & Detail Komponen
* **Font UI:** `Inter` atau `Plus Jakarta Sans` (Google Fonts).
* **Font Angka & Desimal MOORA:** Wajib gunakan class `tabular-nums` (dan/atau font `JetBrains Mono`) pada seluruh kolom nilai desimal (`nilai_normalisasi`, `nilai_terbobot`, `nilai_benefit`, `nilai_cost`, `nilai_moora`, `price`) agar koma desimal sejajar lurus secara vertikal.
* **Kartu:** `bg-white border border-zinc-200 rounded-xl shadow-xs`.
* **Sidebar Aktif:** Latar `#F4F4F5` (`bg-zinc-100`), teks `#18181B` (`font-medium`), tanpa blok warna mencolok.
* **Ikon:** Lucide Icons dengan garis tipis (`stroke-width="1.5"`).

---

## 6. Checklist Implementasi untuk Agent

Saat membangun atau memodifikasi proyek, pastikan hal-hal berikut terpenuhi:
- [ ] Koneksi `.env` mengarah ke database `spk_laptop_moora`.
- [ ] Seluruh 5 Model menggunakan primary key kustom dan `public $timestamps = false;`.
- [ ] Tidak ada fitur autentikasi/login maupun CRUD untuk `laptop` dan `kriteria`.
- [ ] Perhitungan MOORA di `MooraService` menghasilkan angka presisi yang cocok dengan perhitungan Excel (`DECIMAL(18,10)`).
- [ ] Menggunakan *eager loading* (`with(...)`) saat memuat hasil prediksi dan detail perhitungan untuk mencegah *N+1 query problem*.
- [ ] Tampilan responsif (sidebar dapat di-*toggle* pada layar mobile menggunakan Alpine.js).