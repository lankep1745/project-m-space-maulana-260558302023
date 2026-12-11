# M-Space — AI-Powered Business Planner & Smart Financial Calculator

**M-Space** adalah aplikasi web *command center* bisnis dan keuangan berbasis AI yang dirancang khusus untuk **Gen Z Entrepreneur** (UMKM muda, F&B, *thrifting/streetwear*, *digital creator*, dan *micro-brand*). Platform ini menggabungkan 6 kalkulator finansial presisi, AI Co-Pilot strategis (dengan dukungan Gemini API dan Ollama lokal), modul operasional harian, serta analitik kesehatan bisnis dalam satu antarmuka bertema *Tactical Telemetry HUD*.

- **Live Demo:** [https://m-space.my.id/login](https://m-space.my.id/login)
- **Pengembang:** Maulana Ahmad Khairunnas (`NIM: 260558302023`) — TRPL-1A, Politeknik IDN Bogor

---

## Fitur Utama

### 1. 6 Smart Financial Calculators (`MOD-01`)
- **Kalkulator HPP Otomatis (COGS Engine):** Menghitung Harga Pokok Penjualan per unit berdasarkan komponen bahan baku, kemasan, tenaga kerja, dan overhead yang tersinkronisasi langsung dengan data produk.
- **Smart Pricing & Margin Simulator:** Simulasi harga jual optimal dengan kalkulasi potongan biaya platform (*Direct*, *Shopee*, *TikTok Shop*, *GoFood/GrabFood*).
- **Kalkulator BEP (Break-Even Point):** Menghitung titik impas dalam unit terjual maupun nominal omzet (Rp).
- **Budgeting & Modal Awal Planner:** Perencanaan alokasi modal awal (CapEx, OpEx, stok awal, dana darurat, dan marketing).
- **Kalkulator Promo & Diskon:** Simulasi skema promo (*Bundling*, *B1G1*, *Coret Harga*) untuk memastikan margin tetap positif.
- **Kalkulator Gaji & Profit Sharing:** Simulasi pembagian gaji *founder*, kas ditahan, dan distribusi dividen berbasis ekuitas.

### 2. 5 AI Co-Pilot & Floating Copilot (`MOD-02`)
- **AI Business Idea Generator**, **AI Copywriting & Caption Generator**, **AI Financial Roaster & Advisor**, **AI Competitor & SWOT Analyzer**, serta **AI Brand Name & Slogan Maker**.
- **Omnipresent AI Copilot Widget:** Asisten mengambang yang membaca konteks data bisnis aktual pengguna dari database, mendukung Gemini API dan Ollama lokal.

### 3. 5 Modul Operasional & Manajemen (`MOD-03`)
- **Cashflow Tracker:** Pencatatan pemasukan & pengeluaran harian beserta filter rentang tanggal.
- **Manajemen Stok & Inventory Alert:** CRUD produk lengkap dengan SKU, HPP, harga jual, dan indikator *low-stock alert*.
- **Invoice & Struk Digital Generator:** Pembuatan tagihan otomatis dengan ekspor PDF (DomPDF) dan tombol kirim via WhatsApp.
- **Target Omzet & Milestone Tracker:** Pelacakan progres target finansial dengan estimasi *run-rate* harian.
- **Mini CRM (Database Pelanggan):** Manajemen data pelanggan dan histori transaksi.

### 4. Analitik, Edukasi & Ekosistem (`MOD-04`)
- **Interactive Financial Dashboard:** Grafik tren arus kas menggunakan Chart.js dan indikator **Business Health Score (0–100)**.
- **Export Laporan (PDF & Excel `.xlsx`):** Ekspor rekap laporan menggunakan `barryvdh/laravel-dompdf` dan `maatwebsite/excel`.
- **Gen-Z Business Academy & Community Forum:** Modul pembelajaran mikro (dikelola Admin) serta forum diskusi & *pitching wall*.
- **Multi-Role RBAC & Light/Dark HUD:** Pemisahan hak akses `user` dan `admin`, onboarding wizard 5 langkah, serta toggle tema *Alabaster Light* & *Tactical Charcoal Dark*.

---

## Teknologi yang Digunakan

- **Backend:** PHP `^8.3`, Laravel Framework `^13.17`, Laravel Breeze `^2.4`
- **Frontend:** Blade Templates, Tailwind CSS, Alpine.js, Chart.js `^4.6`
- **Database:** MySQL / SQLite
- **Ekspor Dokumen:** `barryvdh/laravel-dompdf`, `maatwebsite/excel`
- **AI Integration:** Gemini API & Local Ollama LLM
- **Build Tool & Testing:** Vite `^8.0`, PHPUnit `^12.5`

---

## Struktur Folder Project

```text
project-m-space-maulana-260558302023/
├── app/
│   ├── Http/
│   │   ├── Controllers/    # Controller kalkulator, AI, operasional, dashboard & admin
│   │   └── Middleware/     # RoleMiddleware & proteksi akses
│   └── Models/             # Model Eloquent (User, Product, Transaction, Invoice, dll.)
├── config/                 # Konfigurasi aplikasi Laravel
├── database/
│   ├── migrations/         # Skema 11+ tabel database
│   └── seeders/            # Seeder akun demo & modul academy
├── public/                 # Asset publik & entry point index.php
├── resources/
│   ├── views/              # Blade templates (dashboard, kalkulator, AI, laporan, admin)
│   ├── css/                # Stylesheet Tailwind CSS
│   └── js/                 # Script Vite & Alpine.js
├── routes/
│   └── web.php             # Definisi seluruh routing web & AI copilot
├── tests/                  # Automated tests (PHPUnit)
├── composer.json           # Dependensi PHP & Composer
├── package.json            # Dependensi Node.js & Vite
└── PRD.md                  # Product Requirements Document lengkap
```

---

## Cara Instalasi

1. **Clone repository:**
   ```bash
   git clone https://github.com/lankep1745/project-m-space-maulana-260558302023.git
   cd project-m-space-maulana-260558302023
   ```

2. **Install dependensi PHP dan Node.js:**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi file `.env`:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database (`DB_CONNECTION`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) serta API key AI (`GEMINI_API_KEY` atau `OLLAMA_URL`) di dalam file `.env`.

4. **Jalankan migrasi dan seeder database:**
   ```bash
   php artisan migrate --seed
   ```

---

## Cara Menjalankan Project

1. **Build asset frontend (atau jalankan dev server Vite):**
   ```bash
   npm run dev
   ```
   *(Untuk production: `npm run build`)*

2. **Jalankan server Laravel di terminal terpisah:**
   ```bash
   php artisan serve
   ```
   Atau gunakan perintah gabungan bawaan project:
   ```bash
   composer run dev
   ```

3. Buka browser dan akses:
   `http://127.0.0.1:8000`
