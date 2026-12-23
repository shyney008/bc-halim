<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $layanan = [
            [
                'judul' => 'Selamat Datang',
                'deskripsi' => 'Panduan kedatangan penumpang internasional di Bandara Halim Perdanakusuma.',
                'slug' => 'selamat-datang',
            ],
            [
                'judul' => 'Barang Kiriman',
                'deskripsi' => 'Lacak status barang kiriman Anda melalui layanan Bea Cukai Halim.',
                'slug' => 'barang-kiriman',
            ],
            [
                'judul' => 'Barang Pindahan',
                'deskripsi' => 'Fasilitas pembebasan bea masuk untuk barang pindahan.',
                'slug' => 'barang-pindahan',
            ],
            [
                'judul' => 'Waspada Penipuan',
                'deskripsi' => 'Kenali modus penipuan yang mengatasnamakan Bea Cukai.',
                'slug' => 'waspada-penipuan',
            ],
            [
                'judul' => 'Registrasi IMEI',
                'deskripsi' => 'Formulir pendaftaran perangkat telekomunikasi dari luar negeri.',
                'slug' => 'imei',
            ],
            [
                'judul' => 'Info Lainnya',
                'deskripsi' => 'Peraturan, kurs pajak, dan informasi kepabeanan terbaru.',
                'slug' => 'info-lainnya',
            ],
        ];

        return view('beranda', compact('layanan'));
    }

    public function search(Request $request)
    {
        $keyword = strtolower(trim($request->query('q', '')));

        $hasil = match ($keyword) {
            'imei' => 'Silakan menuju menu Registrasi IMEI dengan menyiapkan paspor dan boarding pass.',
            'kurs' => 'Kurs pajak mingguan dapat dilihat di halaman Info Lainnya.',
            'help' => 'Coba ketik: imei, kurs, atau barang kiriman.',
            default => "Menampilkan hasil pencarian untuk: {$keyword}",
        };

        return back()->with('hasil_cari', $hasil)->withInput();
    }
}
