<?php

namespace Database\Seeders;

use App\Models\AcademyModule;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database for production readiness.
     */
    public function run(): void
    {
        // 1. Akun Admin / Developer
        $admin = User::create([
            'name' => 'Maulana Ahmad Khairunnas',
            'email' => 'dev@mspace.id',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'business_name' => 'M-Space Command HQ',
            'business_category' => 'Software & Business Incubator',
            'avatar' => null,
            'has_seen_onboarding' => true,
        ]);

        // 2. Akun User Operasional (Onboarding Wizard aktif saat login pertama)
        User::create([
            'name' => 'Maulana Ahmad Khairunnas',
            'email' => 'maulana@mspace.id',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'role' => 'user',
            'business_name' => 'M-Space Venture',
            'business_category' => 'General Commerce',
            'avatar' => null,
            'has_seen_onboarding' => false,
        ]);

        // 3. 5 Modul Edukasi Awal di Gen-Z Business Academy
        $academyData = [
            [
                'title' => 'Anti Boncos Pricing: Cara Hitung Fee Shopee & TikTok Shop Biar Margin Tetap Tebal',
                'slug' => 'anti-boncos-pricing-fee-marketplace',
                'category' => 'Pricing & Margin',
                'read_time_minutes' => 4,
                'content' => "Banyak founder Gen Z mengira margin 30% sudah aman, padahal setelah dipotong biaya admin marketplace (6%–10%), biaya gratis ongkir Xtra, dan voucher toko, net profit bisa sisa 8% saja.\n\nFormula taktis M-Space:\n1. Hitung total HPP riil (Bahan Baku + Kemasan + Tenaga Kerja + Overhead).\n2. Tentukan target net margin minimal 25%–35% untuk produk F&B dan 35%–50% untuk apparel.\n3. Gunakan rumus Gross-Up Price: Harga Jual = (HPP + Target Profit) / (1 - Total % Fee Platform).",
            ],
            [
                'title' => 'Bedah Unit Economics F&B: Kenapa Omzet Gede Tapi Kas Kosong?',
                'slug' => 'bedah-unit-economics-fnb-kas-kosong',
                'category' => 'Cashflow & Finance',
                'read_time_minutes' => 5,
                'content' => "Omzet tinggi di aplikasi pesan-antar sering menipu karena pencairan dana tertahan dan potongan komisi 20% belum dipisahkan dari uang modal.\n\nLangkah disiplin:\n- Pisahkan rekening operasional bisnis dan rekening pribadi sejak hari pertama.\n- Catat setiap pengeluaran kecil (es batu, plastik, ongkos kirim bahan) sebagai komponen HPP atau OpEx.\n- Pantau Business Health Score minimal seminggu sekali untuk mendeteksi kebocoran kas.",
            ],
            [
                'title' => 'Rumus Break-Even Point (BEP) 3 Menit untuk Validasi Produk Baru',
                'slug' => 'rumus-bep-3-menit-validasi-produk',
                'category' => 'Financial Planning',
                'read_time_minutes' => 3,
                'content' => "Sebelum produksi massal, wajib tahu berapa unit minimal yang harus terjual agar balik modal.\n\nBEP Unit = Fixed Cost Bulanan / (Harga Jual per Unit - Variable Cost per Unit).\nJika BEP menuntut kamu menjual 500 cup dalam 30 hari sementara kapasitas bar hanya 10 cup/hari, berarti struktur biaya atau harga jualmu wajib direvisi sebelum launching.",
            ],
            [
                'title' => 'Framework Hook 3 Detik TikTok & Reels untuk Brand Lokal Gen Z',
                'slug' => 'framework-hook-3-detik-tiktok-reels',
                'category' => 'Growth & Copywriting',
                'read_time_minutes' => 4,
                'content' => "Algoritma video pendek menilai retensi di 3 detik pertama. Hindari pembukaan basa-basi seperti 'Halo guys kali ini aku mau...'.\n\nGunakan 3 pola hook berkonversi tinggi:\n1. Contrarian Hook: 'Jangan beli kaos 150 ribuan sebelum cek gramasi kainnya.'\n2. Behind-the-Numbers: 'Modal Rp11.700 per botol, gini cara kami jaga rasa tetap konsisten.'\n3. Problem-Agitation: 'Capek kerja kelompok tapi kopi susu kemanisan semua?'",
            ],
            [
                'title' => 'Aturan Main Gaji & Profit Sharing Co-Founder Biar Bisnis Nggak Pecah Kongsi',
                'slug' => 'aturan-main-gaji-profit-sharing-cofounder',
                'category' => 'Founder Operations',
                'read_time_minutes' => 6,
                'content' => "Kesalahan klasik bisnis bareng teman kampus adalah mencampuradukkan kepemilikan saham (equity) dengan beban kerja operasional harian.\n\nBest practice:\n- Pekerjaan operasional dibayar lewat gaji bulanan berbasis peran (CEO/Ops/Marketing).\n- Sisa laba bersih dibagi setelah menyisihkan minimal 20%–30% Retained Earnings untuk kas ekspansi.\n- Simulasikan pembagian ini secara transparan setiap tutup buku bulanan.",
            ],
        ];

        foreach ($academyData as $module) {
            AcademyModule::create(array_merge($module, ['admin_id' => $admin->id]));
        }
    }
}
