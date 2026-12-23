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
        $keyword = strtolower(trim($request->input('q', '')));

        if ($keyword === '') {
            return back()->with('hasil_cari', [
                'tipe' => 'warning',
                'judul' => 'Kata kunci kosong',
                'pesan' => 'Silakan masukkan kata kunci pencarian seperti "imei", "barang kiriman", atau ketik "help" untuk bantuan.',
            ]);
        }

        // Daftar respons berdasarkan kata kunci
        $kamus = [
            'help' => [
                'tipe' => 'info',
                'judul' => 'Panduan Pencarian',
                'pesan' => 'Kamu bisa mengetik kata kunci berikut: "imei", "barang kiriman", "barang pindahan", "penipuan", "kedatangan", atau "kurs".',
            ],
            'bantuan' => [
                'tipe' => 'info',
                'judul' => 'Panduan Pencarian',
                'pesan' => 'Kamu bisa mengetik kata kunci berikut: "imei", "barang kiriman", "barang pindahan", "penipuan", "kedatangan", atau "kurs".',
            ],
            'imei' => [
                'tipe' => 'success',
                'judul' => 'Registrasi IMEI',
                'pesan' => 'Registrasi IMEI dilakukan untuk perangkat telekomunikasi yang dibawa dari luar negeri. Siapkan paspor, boarding pass, dan nomor IMEI perangkat.',
            ],
            'kiriman' => [
                'tipe' => 'success',
                'judul' => 'Barang Kiriman',
                'pesan' => 'Untuk melacak barang kiriman dari luar negeri, siapkan nomor resi (tracking number) atau nomor CN/PIBK.',
            ],
            'pindahan' => [
                'tipe' => 'success',
                'judul' => 'Barang Pindahan',
                'pesan' => 'Fasilitas pembebasan bea masuk barang pindahan berlaku bagi warga yang kembali menetap di Indonesia sesuai syarat kepabeanan.',
            ],
            'penipuan' => [
                'tipe' => 'warning',
                'judul' => 'Waspada Penipuan',
                'pesan' => 'Bea Cukai tidak pernah meminta transfer pembayaran ke rekening pribadi. Pembayaran resmi hanya melalui kode billing negara.',
            ],
            'kedatangan' => [
                'tipe' => 'success',
                'judul' => 'Kedatangan Penumpang',
                'pesan' => 'Penumpang internasional di Bandara Halim Perdanakusuma wajib mengisi Electronic Customs Declaration (e-CD) sebelum keluar area kedatangan.',
            ],
            'kurs' => [
                'tipe' => 'info',
                'judul' => 'Kurs Pajak',
                'pesan' => 'Kurs pajak digunakan untuk menghitung nilai pabean dan bea masuk dalam rupiah. Silakan cek menu Info Lainnya untuk pembaruan terbaru.',
            ],
        ];

        foreach ($kamus as $kunci => $respon) {
            if (str_contains($keyword, $kunci)) {
                return back()->with('hasil_cari', $respon);
            }
        }

        return back()->with('hasil_cari', [
            'tipe' => 'error',
            'judul' => 'Tidak ditemukan',
            'pesan' => "Maaf, tidak ada informasi yang cocok untuk \"{$request->input('q')}\". Coba ketik \"help\" untuk melihat daftar kata kunci.",
        ]);
    }

}