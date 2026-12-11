# M-Space — Product Requirements Document (PRD)

> **System Context & Architectural Blueprint**
> **Project:** M-Space (AI-Powered Business Planner & Smart Financial Calculator untuk Gen Z Entrepreneur)
> **Scope:** UAS Full-Stack Web Application
> **Tech Stack:** Laravel 13, Blade, Alpine.js, Tailwind CSS, MySQL, DomPDF (`barryvdh/laravel-dompdf`), Maatwebsite Excel (`maatwebsite/excel`), Chart.js, AI Integration (Gemini API with Ollama local fallback)

---

## 1. Visi & Identitas Produk

**M-Space** adalah command center bisnis dan keuangan berbasis AI yang dirancang khusus untuk **Gen Z Entrepreneur** (UMKM muda, F&B, streetwear/thrifting, digital creator, dan micro-brand). Platform ini menggabungkan kalkulator finansial presisi, AI Co-Pilot strategis, pencatatan operasional harian, dan analitik performa bisnis dalam satu workspace berkecepatan tinggi.

---

## 2. Design System: Tactical & Technical Telemetry HUD

Terinspirasi dari **Anduril Lattice** dan **Palantir Foundry**, antarmuka M-Space mengusung estetika **Tactical & Technical Telemetry HUD**:

- **Grid & Structural Borders:** Layout berbasis grid presisi dengan garis pembatas `1px` (*hairline borders*), minim *drop-shadow*, dan pembagian panel modular yang tegas.
- **Tipografi:**
  - **Numeric / Telemetry / Metrics / Code / Badges:** `JetBrains Mono` (tabular-nums untuk seluruh angka, nominal Rp, persentase margin, SKU, dan timestamp).
  - **UI / Headings / Body:** Sans-serif teknis berkejelasan tinggi (`Inter` / `Space Grotesk`).
- **Labeling Convention:** Label teknis `UPPERCASE` dengan *letter-spacing* lebar (`tracking-widest`), prefix/kode modul (contoh: `MOD-01 // HPP_CALC`, `SYS.STATUS: NOMINAL`).
- **Color System:**
  - **Accent Primary:** International Orange (`#FF4F00`) untuk CTA kritis, indikator aktif, garis telemetry, dan alert prioritas tinggi.
  - **Light Mode (Alabaster):** Background `#F4F5F7`, Surface `#FFFFFF`, Border `#D8DCE3`, Text Primary `#0F172A`.
  - **Dark Mode (Tactical Charcoal):** Background `#0A0B0E`, Surface `#12141A`, Border `#1F242D`, Text Primary `#F1F5F9`.
- **Custom Loading Screen:** Telemetry initialization overlay beranimasi (scanline, system boot sequence, readiness percentage) saat transisi modul berat / AI processing.

---

## 3. Arsitektur Keamanan & Multi-Role RBAC

Sistem menggunakan **Role-Based Access Control (RBAC)** melalui kolom `users.role` (`enum: ['user', 'admin']`) dan middleware `'role'` (`App\Http\Middleware\RoleMiddleware`):

| Role | Label | Hak Akses & Kapabilitas |
| :--- | :--- | :--- |
| **`user`** | Gen Z Entrepreneur | Akses penuh ke seluruh 6 Smart Calculators, 5 AI Co-Pilot tools, CRUD operasional (Products, HPP Components, Transactions, Customers, Invoices, Targets), Financial Dashboard, Export PDF/Excel, Business Health Score, membaca Academy Modules, serta berpartisipasi di Community Forum & Pitching Wall. Seluruh data operasional diisolasi per `user_id`. |
| **`admin`** | Mentor / Superadmin | Akses penuh manajemen platform: CRUD `academy_modules` (Gen-Z Bite-Sized Business Academy), moderasi `forum_posts` dan `forum_comments`, monitoring statistik agregat pengguna & kesehatan ekosistem, serta akses penuh ke panel `/admin/*`. |

---

## 4. Rincian Lengkap 22 Fitur Utama

### MODUL 1 — 6 Smart Calculators (`MOD-01`)

1. **Kalkulator HPP Otomatis (COGS Engine)**
   - Menghitung Harga Pokok Penjualan per unit berdasarkan breakdown `hpp_components` (`bahan_baku`, `kemasan`, `tenaga_kerja`, `overhead`).
   - Terintegrasi langsung dengan data `products` sehingga perubahan komponen otomatis menyinkronkan `products.hpp_price`.
2. **Smart Pricing & Margin Simulator**
   - Simulasi harga jual optimal dengan kalkulasi otomatis potongan biaya platform marketplace (**Direct 0%**, **Shopee**, **TikTok Shop**, **GoFood/GrabFood**), margin bersih (Rp & %), serta markup percentage.
3. **Kalkulator BEP (Break-Even Point)**
   - Menghitung titik impas dalam **Unit terjual** dan **Nominal Omzet (Rp)** berdasarkan Fixed Cost bulanan, Variable Cost (HPP per unit), dan Harga Jual.
4. **Budgeting & Modal Awal Planner**
   - Perencanaan alokasi modal awal (CapEx peralatan, OpEx bulan pertama, stok awal, dana darurat, dan budget marketing/launching).
5. **Kalkulator Promo & Diskon**
   - Simulasi skema promo (**Bundling**, **Buy 1 Get 1 / B1G1**, **Coret Harga / Percentage Discount**) lengkap dengan validasi apakah promo masih menghasilkan net profit positif atau boncos.
6. **Kalkulator Gaji & Profit Sharing Co-Founder**
   - Pembagian gaji pokok founder, alokasi kas ditahan (*retained earnings*), dan distribusi dividen/profit sharing berbasis persentase kontribusi atau equity split.

### MODUL 2 — 5 AI Co-Pilot (`MOD-02`)

Seluruh interaksi AI disimpan dalam tabel `ai_histories` (`feature_type`, `prompt_input`, `ai_response`) menggunakan **Gemini API** sebagai primary provider dan **Ollama** sebagai local fallback.

7. **AI Business Idea Generator**
   - Menghasilkan ide bisnis yang relevan dengan tren Gen Z berdasarkan modal tersedia, minat/hobi, lokasi target, dan profil risiko.
8. **AI Copywriting & Caption Generator**
   - Membuat copywriting siap pakai untuk TikTok hook, Instagram Reels/Carousel caption, WhatsApp broadcast, dan deskripsi produk marketplace.
9. **AI Financial Roaster & Advisor**
   - Mengaudit kondisi keuangan aktual pengguna (omzet, pengeluaran, margin produk, rasio hutang/invoice unpaid) lalu memberikan *roasting* jujur ala Gen Z sekaligus rekomendasi perbaikan taktis.
10. **AI Competitor & SWOT Analyzer**
    - Menganalisis posisi brand dibanding kompetitor dalam format matriks Strengths, Weaknesses, Opportunities, Threats (SWOT) serta strategi diferensiasi.
11. **AI Brand Name & Slogan Maker**
    - Menghasilkan daftar nama brand unik, ketersediaan konsep handle sosial media, dan tagline/slogan yang *catchy*.

### MODUL 3 — 5 Operasional & CRUD (`MOD-03`)

12. **Cashflow Tracker (Pemasukan & Pengeluaran)**
    - Pencatatan arus kas harian (`transactions`: `income` / `expense`), kategorisasi otomatis, filter rentang tanggal, dan ringkasan net cashflow.
13. **Manajemen Stok & Inventory Alert**
    - CRUD katalog produk (`products`) lengkap dengan SKU, stok berjalan, harga HPP, harga jual, platform marketplace, serta indikator alert visual (`LOW_STOCK_ALERT`) ketika `stock <= min_stock_alert`.
14. **Invoice & Struk Digital Generator**
    - Pembuatan tagihan pelanggan (`invoices`) dengan nomor unik otomatis, multi-item (`items_json`), diskon, status `paid`/`unpaid`, **Download PDF (DomPDF)**, dan **WhatsApp Share** pre-filled message.
15. **Target Omzet & Milestone Tracker**
    - Penetapan target finansial (`targets`: `target_amount`, `current_amount`, `deadline`) dengan progress bar telemetry, estimasi run-rate harian yang dibutuhkan, dan status pencapaian.
16. **Mini CRM (Database Pelanggan)**
    - Pengelolaan data pelanggan (`customers`: nama, nomor WhatsApp, `total_orders`, `total_spent`, `notes`) yang terhubung dengan riwayat `invoices` untuk identifikasi pelanggan loyal/repeat buyer.

### MODUL 4 — 6 Analytics & Ekosistem (`MOD-04`)

17. **Interactive Financial Dashboard**
    - Visualisasi interaktif menggunakan **Chart.js** menampilkan tren pemasukan vs pengeluaran 90 hari, komposisi kategori biaya, performa produk terlaris, dan ringkasan KPI real-time.
18. **Export Laporan Keuangan (PDF & Excel)**
    - Ekspor laporan arus kas, rekap HPP produk, dan daftar invoice ke format **PDF** (`barryvdh/laravel-dompdf`) dan **Excel `.xlsx`** (`maatwebsite/excel`).
19. **Gen-Z Bite-Sized Business Academy**
    - Pusat pembelajaran mikro (`academy_modules`) berdurasi baca singkat (`read_time_minutes`) dengan kategori praktis (Pricing, Cashflow, TikTok Growth, Branding). Dikelola penuh (CRUD) oleh `admin` dan dibaca oleh `user`.
20. **Community Forum & Pitching Wall**
    - Ruang diskusi dan pitching ide bisnis (`forum_posts` & `forum_comments`) dengan sistem tagging, diskusi interaktif, dan mekanisme `upvotes`.
21. **Business Health Score (Gamifikasi 0–100)**
    - Skor kesehatan bisnis dinamis `0–100` yang dihitung dari kombinasi: rasio profitabilitas cashflow, kepatuhan stok aman (`stock > min_stock_alert`), rasio invoice lunas, progres target omzet, dan margin rata-rata produk.
22. **Technical Telemetry HUD & Light/Dark Workspace Theme**
    - Toggle persisten antara **Alabaster Light Mode (`#F4F5F7`)** dan **Tactical Charcoal Dark Mode (`#0A0B0E`)**, lengkap dengan status bar telemetry real-time dan custom animated telemetry loading screen.
23. **Interactive Step-by-Step Onboarding Wizard (`<x-onboarding-wizard />`)**
    - Tur panduan 5 langkah bergaya HUD modal overlay untuk pengguna baru (`users.has_seen_onboarding === false`), dilengkapi tombol shortcut ke fitur inti serta tombol `[ ? GUIDE ]` di Top Telemetry Header Bar untuk dibuka ulang kapan saja.
24. **Smart Omnipresent AI Copilot Widget (`POST /ai/copilot/chat`)**
    - Floating AI Copilot (`[ AI // COPILOT ]`) 24/7 di seluruh halaman dengan *Context-Aware System Prompt* (menyuntikkan data bisnis, cashflow, produk, HPP, dan stok rendah aktual dari MySQL), Dual-Engine Connector (**Gemini 2.5 Flash** + **Ollama local fallback** + **Database-Aware Offline Diagnostic**), Quick Prompt Chips, dan pencatatan ke `ai_histories`.

---

## 5. Arsitektur Database (11 Entitas Inti)

1. **`users`** — Akun autentikasi, `role` (`user`/`admin`), `business_name`, `business_category`, `avatar`, `has_seen_onboarding` (boolean default `false`).
2. **`products`** — Master produk milik user (`user_id` FK), `sku`, `stock`, `min_stock_alert`, `hpp_price`, `selling_price`, `marketplace_platform`, `marketplace_fee_percent`.
3. **`hpp_components`** — Komponen pembentuk HPP (`product_id` FK `cascadeOnDelete`), `component_name`, `cost_per_unit`, `category` (`bahan_baku`, `kemasan`, `tenaga_kerja`, `overhead`).
4. **`transactions`** — Catatan cashflow (`user_id` FK), `type` (`income`/`expense`), `category`, `amount`, `description`, `transaction_date`.
5. **`customers`** — Database Mini CRM (`user_id` FK), `name`, `whatsapp`, `total_orders`, `total_spent`, `notes`.
6. **`invoices`** — Invoice & struk digital (`user_id` FK, `customer_id` nullable FK), `invoice_number` (unique), `items_json` (json), `subtotal`, `discount`, `total_amount`, `status` (`paid`/`unpaid`).
7. **`targets`** — Target omzet & milestone (`user_id` FK), `title`, `target_amount`, `current_amount`, `deadline`.
8. **`ai_histories`** — Log generasi AI Co-Pilot (`user_id` FK), `feature_type`, `prompt_input`, `ai_response`.
9. **`academy_modules`** — Konten edukasi bisnis (`admin_id` FK -> `users`), `title`, `slug` (unique), `category`, `content`, `read_time_minutes`.
10. **`forum_posts`** — Thread diskusi & pitching (`user_id` FK), `title`, `body`, `tag`, `upvotes`.
11. **`forum_comments`** — Komentar pada thread (`post_id` FK `cascadeOnDelete`, `user_id` FK), `comment`.

---

## 6. Aturan Pengembangan Tetap

- Seluruh kode backend mengikuti standar Laravel 13, Eloquent ORM dengan type hints & casts yang ketat, dan validasi input FormRequest/Controller.
- Seluruh route privat dilindungi middleware `auth`, sedangkan endpoint khusus Mentor/Superadmin dan User dilindungi alias middleware `'role'`.
- Setiap perhitungan finansial menggunakan tipe data presisi (`decimal(15,2)` di MySQL, cast `decimal:2` di Model).
- Tidak ada fitur yang dihilangkan; seluruh 22 fitur di atas menjadi kontrak kerja dari Step 2 hingga final deployment demo UAS.
