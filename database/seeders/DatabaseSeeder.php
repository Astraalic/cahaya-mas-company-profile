<?php
namespace Database\Seeders;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        User::updateOrCreate(
            ["email" => "admin@cahayamas.co.id"],
            ["name" => "Administrator", "password" => Hash::make("admin123")]
        );

        CompanyProfile::updateOrCreate(
            ["company_name" => "PT Cahaya Mas Tbk"],
            [
                "tagline" => "Menerangi Masa Depan, Membangun Negeri Secara Berkelanjutan",
                "about" => "PT Cahaya Mas Tbk adalah perusahaan konglomerasi nasional yang bergerak di bidang energi terbarukan, infrastruktur kelistrikan, otomasi industri, dan teknologi digital terpadu di Indonesia.",
                "vision" => "Menjadi pemimpin solusi energi bersih dan infrastruktur industri terintegrasi di Asia Tenggara pada tahun 2030.",
                "mission" => "1. Menghadirkan inovasi energi ramah lingkungan yang efisien.\n2. Membangun ekosistem infrastruktur digital berstandar internasional.\n3. Memberikan nilai tambah berkelanjutan bagi pemangku kepentingan dan masyarakat.",
                "address" => "Menara Cahaya Mas Lt. 28, Jl. Jend. Sudirman Kav. 45, Jakarta Selatan",
                "email" => "corporate@cahayamas.co.id",
                "phone" => "(021) 555-8890"
            ]
        );

        $products = [
            ["name" => "Cahaya Solar Grid 500kW", "category" => "Energi Terbarukan", "price" => 1250000000, "description" => "Sistem pembangkit listrik tenaga surya (PLTS) industrial dengan efisiensi tinggi dan pemantauan IoT real-time."],
            ["name" => "Smart Sub-Station Automation", "category" => "Infrastruktur Listrik", "price" => 850000000, "description" => "Panel kendali gardu induk otomatis berbasis SCADA untuk distribusi daya kawasan industri."],
            ["name" => "CahayaCloud ERP Enterprise", "category" => "Solusi Digital", "price" => 180000000, "description" => "Platform manajemen rantai pasok, inventori, dan akuntansi terintegrasi untuk perusahaan manufaktur."],
            ["name" => "EV Fast Charging Station 150kW", "category" => "Mobilitas Hijau", "price" => 420000000, "description" => "Stasiun pengisian daya cepat kendaraan listrik komersial dengan sistem pembayaran terintegrasi."]
        ];
        foreach ($products as $p) {
            Product::updateOrCreate(["name" => $p["name"]], $p);
        }

        $articles = [
            ["title" => "PT Cahaya Mas Tbk Resmikan Proyek PLTS Terapung 50 MW di Jawa Barat", "author" => "Corporate Communications", "content" => "Jakarta — PT Cahaya Mas Tbk resmi mengoperasikan fasilitas Pembangkit Listrik Tenaga Surya (PLTS) terapung berkapasitas 50 MW sebagai wujud komitmen transisi energi bersih nasional."],
            ["title" => "Ekspansi Infrastruktur Stasiun Pengisian Kendaraan Listrik di 15 Kota", "author" => "Divisi Energi Hijau", "content" => "Perseroan menargetkan pembangunan 120 titik SPKLU berkecepatan tinggi di jalur utama tol Trans-Jawa dan Sumatera sepanjang tahun berjalan."],
            ["title" => "Laporan Kinerja Tahunan: Laba Bersih Tumbuh 24,5% YoY", "author" => "Investor Relations", "content" => "Didorong oleh tingginya permintaan solusi otomasi industri dan efisiensi operasional, PT Cahaya Mas Tbk mencatatkan pertumbuhan pendapatan konsolidasi yang solid."]
        ];
        foreach ($articles as $a) {
            Article::updateOrCreate(["title" => $a["title"]], $a);
        }

        $galleries = [
            ["title" => "Peresmian Gardu Induk Otomatis Cikarang", "category" => "Operasional", "caption" => "Tim engineering melakukan uji kelayakan sistem SCADA bertegangan tinggi.", "image" => "galleries/sample-1.jpg"],
            ["title" => "Program CSR Beasiswa Vokasi Energi Terbarukan", "category" => "CSR", "caption" => "Penyerahan bantuan laboratorium panel surya untuk SMK teknik di Banten.", "image" => "galleries/sample-2.jpg"],
            ["title" => "Rapat Umum Pemegang Saham Tahunan (RUPST)", "category" => "Korporasi", "caption" => "Jajaran direksi memaparkan strategi ekspansi bisnis berkelanjutan.", "image" => "galleries/sample-3.jpg"]
        ];
        foreach ($galleries as $g) {
            Gallery::updateOrCreate(["title" => $g["title"]], $g);
        }
    }
}