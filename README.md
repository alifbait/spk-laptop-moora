<div align="center">

# 💻 SPK Pemilihan Laptop — Metode MOORA

**Sistem Pendukung Keputusan Berbasis Web untuk Rekomendasi Laptop Optimal**
*Mengolah 59.844 data alternatif laptop dengan metode Multi-Objective Optimization on the basis of Ratio Analysis (MOORA)*

[![Laravel](https://img.shields.io/badge/Laravel-11%2F12-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-InnoDB-4479A1?style=flat-square&logo=mysql&logoColor=white)](https://www.mysql.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-Minimalist_UI-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![Alpine.js](https://img.shields.io/badge/Alpine.js-Interactive-8BC0D0?style=flat-square&logo=alpinedotjs&logoColor=black)](https://alpinejs.dev)

[Fitur Utama](#-fitur-utama) • [Metode MOORA](#-metode--profil-bobot-moora) • [Arsitektur Database](#-arsitektur-database) • [Cara Instalasi](#-panduan-instalasi-cepat) • [Referensi](#-referensi-akademis)

</div>

---

## 📌 Tentang Proyek

Aplikasi ini merupakan implementasi **Sistem Pendukung Keputusan (SPK)** untuk mata kuliah **Sistem Informasi** yang membantu pengguna menemukan laptop terbaik sesuai anggaran dan kebutuhan penggunaan.

Berbeda dari pencarian spesifikasi biasa, sistem ini melakukan **normalisasi vektor dan optimasi multikriteria (MOORA)** terhadap seluruh alternatif laptop yang memenuhi batas harga dari dataset **59.844 unit laptop**, lalu menyimpan **Top 20 peringkat terbaik** beserta transparansi matriks perhitungannya agar dapat diaudit kembali melalui fitur riwayat.

> **Kenapa Tanpa Login & Master Data Dikunci (*Read-Only*)?**
> Dalam metode MOORA, satu saja data ekstrem (*outlier*) yang diinput sembarangan akan merusak pembagi normalisasi ($\sqrt{\sum x_{ij}^2}$) untuk seluruh alternatif lain. Oleh karena itu, data `laptop` dan `kriteria` dikunci sebagai *read-only* di antarmuka web demi menjaga integritas matematis dan konsistensi dengan rancangan 5 tabel ERD.

---

## ✨ Fitur Utama

| Modul | Route | Kemampuan Utama |
| :--- | :---: | :--- |
| **Dashboard** | `/` | 4 kartu statistik real-time (Total Laptop, Kriteria, Riwayat, Rentang Harga), CTA cepat, dan 5 riwayat prediksi terbaru. |
| **Prediksi MOORA** | `/prediksi/create` | Input anggaran Rupiah + slider interaktif, *live preview* nominal, 4 **Profil Kebutuhan** (bobot dinamis sah MOORA), serta filter opsional Merek & Minimal RAM. |
| **Riwayat & Hasil** | `/prediksi` & `/prediksi/{id}` | **Podium Top 3**, tabel peringkat Top 20 dengan bar skor relatif, **Tab Detail Perhitungan MOORA** (`C01`–`C05`), deteksi bobot efektif, tombol **Salin Ringkasan**, hapus riwayat (*cascade*), dan **Cetak / Export PDF**. |
| **Data Laptop** | `/laptop` | Katalog *read-only* berisi **59.844 laptop** dengan pencarian cepat, filter chip merek, dan *windowed pagination*. |
| **Data Kriteria** | `/kriteria` | Tabel 5 kriteria acuan jurnal, *stacked weight distribution bar*, dan ringkasan rumus normalisasi & optimasi MOORA. |

---

## 🧮 Metode & Profil Bobot MOORA

Sistem mengevaluasi setiap laptop berdasarkan 5 kriteria dari dataset **Computer Prices 2025** (dengan konversi kurs tetap `1 USD = Rp 16.000`, yang secara matematis bersifat *scale-invariant* sehingga tidak mengubah rasio normalisasi):

| Kode | Kriteria | Kolom Dataset | Jenis | Standar (Jurnal) | Gaming & 3D | Programming | Kuliah / Hemat |
| :---: | :--- | :---: | :---: | :---: | :---: | :---: | :---: |
| `C01` | Processor | `cpu_tier` | `Benefit` | **0,30** | 0,25 | 0,35 | 0,20 |
| `C02` | GPU | `gpu_tier` | `Benefit` | **0,25** | 0,35 | 0,10 | 0,10 |
| `C03` | RAM | `ram_gb` | `Benefit` | **0,10** | 0,15 | 0,30 | 0,20 |
| `C04` | Layar | `refresh_hz` | `Benefit` | **0,10** | 0,15 | 0,10 | 0,10 |
| `C05` | Harga | `price` | `Cost` | **0,25** | 0,10 | 0,15 | 0,40 |
| | **Total Bobot** | | | **1,00** | **1,00** | **1,00** | **1,00** |

<details>
<summary><b>📐 Klik untuk melihat Rumus Matematis & Alur Optimasi di <code>MooraService</code></b></summary>

<br>

1. **Normalisasi Matriks Keputusan** terhadap seluruh alternatif $m$ yang lolos filter (`price <= batas_harga`):
   $$x_{ij}^* = \frac{x_{ij}}{\sqrt{\sum_{i=1}^{m} x_{ij}^2}}$$

2. **Matriks Normalisasi Terbobot:**
   $$v_{ij} = w_j \cdot x_{ij}^*$$

3. **Nilai Optimasi MOORA ($Y_i$):**
   $$Y_i = \sum_{j \in \text{Benefit}} w_j x_{ij}^* - \sum_{j \in \text{Cost}} w_j x_{ij}^*$$

4. **Optimasi Performa (~60.000 Baris):**
   - Pembagi akar kuadrat $\sqrt{\sum x_{ij}^2}$ dihitung langsung dalam **1 query agregat SQL** atas seluruh alternatif yang lolos filter (dilengkapi proteksi *division by zero*).
   - Peringkat **Top 20** tertinggi disimpan ke `prediksi`, `hasil_prediksi`, dan `detail_perhitungan` dalam satu `DB::transaction()` menggunakan presisi `DECIMAL(18,10)`.

</details>

---

## 🗄️ Arsitektur Database

Basis data `spk_laptop_moora` terdiri dari tepat **5 tabel** dengan relasi `ON DELETE CASCADE` untuk menjaga kebersihan data riwayat:

```mermaid
erDiagram
    PREDIKSI ||--o{ HASIL_PREDIKSI : menghasilkan
    LAPTOP ||--o{ HASIL_PREDIKSI : dinilai
    HASIL_PREDIKSI ||--o{ DETAIL_PERHITUNGAN : memiliki
    KRITERIA ||--o{ DETAIL_PERHITUNGAN : digunakan

    LAPTOP {
        int id_laptop PK
        int id_dataset UK
        varchar merek
        varchar model
        year release_year
        tinyint cpu_tier
        tinyint gpu_tier
        decimal ram_gb
        int refresh_hz
        decimal price
    }
    KRITERIA {
        int id_kriteria PK
        varchar kode_kriteria UK
        varchar nama_kriteria
        decimal bobot
        enum jenis
    }
    PREDIKSI {
        int id_prediksi PK
        decimal batas_harga
        datetime tanggal_prediksi
    }
    HASIL_PREDIKSI {
        int id_hasil PK
        int id_prediksi FK
        int id_laptop FK
        decimal nilai_benefit
        decimal nilai_cost
        decimal nilai_moora
        int peringkat
    }
    DETAIL_PERHITUNGAN {
        int id_detail PK
        int id_hasil FK
        int id_kriteria FK
        decimal nilai_awal
        decimal nilai_normalisasi
        decimal nilai_terbobot
    }
```

---

## 🚀 Panduan Instalasi Cepat

> Frontend menggunakan **Tailwind CSS, Alpine.js, dan Lucide Icons via CDN**, sehingga kamu **tidak perlu menjalankan `npm install` maupun `npm run dev`**.

### Prasyarat
- PHP `>= 8.2` & Composer
- MySQL / MariaDB (XAMPP / Laragon)

### Langkah-langkah

1. **Clone repositori & instal dependensi PHP**
   ```bash
   git clone https://github.com/alifbait/spk-laptop-moora.git
   cd spk-laptop-moora
   composer install
   ```

2. **Siapkan file `.env`**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database dan session di `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=spk_laptop_moora
   DB_USERNAME=root
   DB_PASSWORD=

   SESSION_DRIVER=file
   CACHE_STORE=file
   QUEUE_CONNECTION=sync
   ```

3. **Import struktur database**
   - Buat database baru bernama `spk_laptop_moora` di phpMyAdmin.
   - Import file `database/spk_laptop_moora.sql` (berisi 5 tabel + 5 data default `kriteria`).

4. **Isi dataset laptop (Opsional jika tabel `laptop` masih kosong)**
   - Unduh dataset *Computer Prices 2025* dari Kaggle, sesuaikan path file CSV pada `database/seeders/LaptopSeeder.php`, lalu jalankan:
     ```bash
     php artisan db:seed --class=LaptopSeeder
     ```

5. **Jalankan aplikasi**
   ```bash
   php artisan config:clear
   php artisan serve
   ```
   Buka **`http://127.0.0.1:8000`** di browser.

---

<details>
<summary><b>📂 Struktur Direktori Penting</b></summary>

```text
├── app/
│   ├── Http/Controllers/
│   │   ├── DashboardController.php
│   │   ├── KriteriaController.php
│   │   ├── LaptopController.php
│   │   └── PrediksiController.php
│   ├── Models/
│   │   ├── DetailPerhitungan.php
│   │   ├── HasilPrediksi.php
│   │   ├── Kriteria.php
│   │   ├── Laptop.php
│   │   └── Prediksi.php
│   └── Services/
│       └── MooraService.php          # Mesin perhitungan MOORA & transaksi DB
├── database/
│   ├── seeders/LaptopSeeder.php      # Streaming importer CSV (59.844 laptop)
│   └── spk_laptop_moora.sql          # Skema 5 tabel + master kriteria
├── resources/views/
│   ├── layouts/app.blade.php         # Master layout & @media print PDF
│   ├── dashboard.blade.php
│   ├── kriteria/index.blade.php
│   ├── laptop/index.blade.php
│   └── prediksi/
│       ├── create.blade.php
│       ├── index.blade.php
│       └── show.blade.php
└── routes/web.php
```

</details>

---

## 📚 Referensi Akademis

1. **Jurnal Acuan Kriteria & Metode MOORA:**
   Premana, P. H., Putra, I. N. T. A., Sudipa, I. G. I., & Kartini, K. S. (2022). *Sistem Pendukung Keputusan Pemilihan Spesifikasi Laptop High-End Menggunakan Metode MOORA pada UD. Griya IT*. Jurnal Informatika Universitas Pamulang, 7(2), 358–368. https://doi.org/10.32493/informatika.v7i2.15693
2. **Dataset Alternatif Laptop:**
   paperxd. (2025). *Computer Prices 2025 [Dataset]*. Kaggle. https://www.kaggle.com/competitions/computer-prices-2025/data

---

<div align="center">
<sub>Dibangun untuk Tugas Mata Kuliah Sistem Informasi — Program Studi Teknik Informatika, Universitas Trunojoyo Madura (2026)</sub>
</div>