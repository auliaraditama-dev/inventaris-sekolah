<?php

namespace App\Http\Controllers;

class LandingController extends Controller
{
    public function index()
    {
        $fiturs = [
            [
                "title" => "Manajemen Barang",
                "desc" => "Kelola semua data barang secara efisien dan mudah.",
                "icon" => "box",
                "color" => "bg-indigo-100 text-indigo-600",
                "points" => ["Tambah barang", "Edit data", "Kategori"]
            ],
            [
                "title" => "Peminjaman",
                "desc" => "Pantau dan kelola peminjaman secara real-time.",
                "icon" => "clipboard-list",
                "color" => "bg-green-100 text-green-600",
                "points" => ["Request", "Approval", "History"]
            ],
            [
                "title" => "Stok Barang",
                "desc" => "Kontrol stok masuk & keluar dengan akurat.",
                "icon" => "bar-chart-3",
                "color" => "bg-yellow-100 text-yellow-600",
                "points" => ["Stok masuk", "Stok keluar", "Log"]
            ],
            [
                "title" => "Laporan",
                "desc" => "Buat laporan otomatis dan filter data dengan mudah.",
                "icon" => "file-text",
                "color" => "bg-blue-100 text-blue-600",
                "points" => ["Export", "Filter", "Statistik"]
            ],
            [
                "title" => "User Management",
                "desc" => "Kelola admin dan user dengan hak akses jelas.",
                "icon" => "users",
                "color" => "bg-pink-100 text-pink-600",
                "points" => ["Role", "Akses", "Multi user"]
            ],
            [
                "title" => "Keamanan",
                "desc" => "Proteksi data dan akses sistem secara maksimal.",
                "icon" => "shield",
                "color" => "bg-red-100 text-red-600",
                "points" => ["Login aman", "Validasi", "Proteksi"]
            ]
        ];

        $aboutFeatures = [
            [
                "title" => "Modern UI",
                "desc" => "Desain tampilan kekinian dengan pengalaman interaktif yang intuitif.",
                "icon" => "monitor"
            ],
            [
                "title" => "Realtime",
                "desc" => "Data selalu diperbarui secara otomatis tanpa refresh halaman.",
                "icon" => "refresh-cw"
            ],
            [
                "title" => "Aman",
                "desc" => "Sistem login & role-based access untuk keamanan maksimal.",
                "icon" => "shield"
            ],
            [
                "title" => "Responsive",
                "desc" => "Tampilan optimal di semua device, desktop maupun mobile.",
                "icon" => "smartphone"
            ]
        ];

        $stats = [
            ["title" => "Total Barang", "value" => 120, "icon" => "box"],
            ["title" => "Dipinjam", "value" => 45, "icon" => "clipboard"],
            ["title" => "Ruangan", "value" => 10, "icon" => "home"],
            ["title" => "Admin", "value" => 5, "icon" => "users"]
        ];

        $alurSteps = [
            ["number" => "1", "desc" => "Input Barang", "icon" => "package"],
            ["number" => "2", "desc" => "Ajukan Pinjam", "icon" => "send"],
            ["number" => "3", "desc" => "Approval Admin", "icon" => "check-circle"],
            ["number" => "4", "desc" => "Update Stok", "icon" => "refresh-cw"]
        ];

        $keunggulan = [
            ["title" => "Modern UI", "desc" => "Desain tampilan kekinian dengan pengalaman interaktif yang intuitif.", "icon" => "monitor"],
            ["title" => "Realtime", "desc" => "Data selalu diperbarui otomatis tanpa perlu reload.", "icon" => "refresh-cw"],
            ["title" => "Aman", "desc" => "Sistem login & role-based access memastikan keamanan data.", "icon" => "shield"]
        ];

        $barang = [
            ["id" => 1, "name" => "Laptop Asus", "category" => "Elektronik", "stock" => 10, "status" => "Tersedia"],
            ["id" => 2, "name" => "Proyektor Epson", "category" => "Elektronik", "stock" => 3, "status" => "Dipinjam"],
            ["id" => 3, "name" => "Kursi Lab", "category" => "Furniture", "stock" => 0, "status" => "Habis"]
        ];

        $aktivitas = [
            ["id" => 1, "icon" => '<i data-lucide="package"></i>', "text" => "Barang <b>Laptop Asus</b> ditambahkan", "time" => "2 menit lalu"],
            ["id" => 2, "icon" => '<i data-lucide="send"></i>', "text" => "Peminjaman <b>Proyektor</b> oleh siswa", "time" => "10 menit lalu"],
            ["id" => 3, "icon" => '<i data-lucide="check"></i>', "text" => "Barang dikembalikan", "time" => "1 jam lalu"]
        ];

        $faq = [
            ["question" => "Bagaimana cara meminjam barang?", "answer" => "Login lalu pilih barang dan ajukan peminjaman."],
            ["question" => "Apakah sistem ini gratis?", "answer" => "Ya, bisa digunakan untuk kebutuhan sekolah."],
            ["question" => "Berapa lama waktu approval peminjaman?", "answer" => "Biasanya admin memproses peminjaman dalam 1x24 jam."],
            ["question" => "Bagaimana cara mengembalikan barang?", "answer" => "Masuk ke menu peminjaman, pilih barang yang dipinjam, lalu klik 'Kembalikan'."],
            ["question" => "Apakah saya bisa melihat history peminjaman?", "answer" => "Ya, semua peminjaman tercatat dan bisa dilihat di menu History."],
            ["question" => "Apakah stok barang diperbarui otomatis?", "answer" => "Ya, setiap peminjaman dan pengembalian barang langsung mempengaruhi stok."],
            ["question" => "Apakah sistem ini bisa digunakan di HP?", "answer" => "Ya, tampilan responsive dan bisa digunakan di semua device."],
            ["question" => "Siapa yang bisa mengakses admin?", "answer" => "Hanya user dengan role admin yang bisa mengelola semua data sistem."]
        ];

        return view('welcome', compact('fiturs', 'aboutFeatures', 'stats', 'alurSteps', 'keunggulan', 'barang', 'aktivitas', 'faq'));
    }
}
