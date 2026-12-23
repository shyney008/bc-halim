<?php

namespace App\Http\Controllers;

class LayananController extends Controller
{
    public function show($slug)
    {
        $dataLayanan = [
            'selamat-datang' => [
                'judul' => 'Selamat Datang',
                'ringkasan' => 'Panduan kedatangan penumpang internasional di Bandara Halim Perdanakusuma.',
                'poin' => [
                    'Siapkan paspor dan dokumen perjalanan.',
                    'Isi deklarasi kedatangan sesuai ketentuan yang berlaku.',
                    'Laporkan barang bawaan yang wajib diberitahukan kepada petugas.',
                    'Ikuti pemeriksaan kepabeanan apabila diarahkan petugas.',
                ],
                'catatan' => 'Ketentuan barang bawaan dan pembebasan bea masuk mengikuti peraturan kepabeanan yang berlaku.',
            ],

            'barang-kiriman' => [
                'judul' => 'Barang Kiriman',
                'ringkasan' => 'Informasi mengenai pemeriksaan dan pelacakan status barang kiriman.',
                'poin' => [
                    'Siapkan nomor resi atau nomor barang kiriman.',
                    'Periksa status pengiriman melalui kanal pelacakan resmi.',
                    'Pastikan data penerima sesuai dengan dokumen pengiriman.',
                    'Ikuti petunjuk penyelesaian apabila terdapat proses kepabeanan.',
                ],
                'catatan' => 'Informasi tagihan dan pembayaran harus diverifikasi melalui kanal resmi Bea Cukai.',
            ],

            'barang-pindahan' => [
                'judul' => 'Barang Pindahan',
                'ringkasan' => 'Informasi fasilitas kepabeanan untuk barang pindahan dari luar negeri.',
                'poin' => [
                    'Siapkan dokumen identitas dan dokumen perjalanan.',
                    'Siapkan daftar rincian barang pindahan.',
                    'Siapkan dokumen pendukung kepindahan.',
                    'Ajukan dokumen sesuai prosedur yang berlaku.',
                ],
                'catatan' => 'Pembebasan bea masuk memiliki persyaratan dan ketentuan khusus. Tidak semua barang otomatis mendapatkan fasilitas.',
            ],

            'waspada-penipuan' => [
                'judul' => 'Waspada Penipuan',
                'ringkasan' => 'Kenali modus penipuan yang mengatasnamakan petugas Bea Cukai.',
                'poin' => [
                    'Waspadai permintaan transfer ke rekening pribadi.',
                    'Jangan mudah percaya pada pesan atau telepon yang mengancam.',
                    'Periksa informasi melalui kanal resmi Bea Cukai.',
                    'Jangan memberikan data pribadi kepada pihak yang tidak dikenal.',
                ],
                'catatan' => 'Pembayaran pungutan negara dilakukan melalui mekanisme resmi, bukan rekening pribadi.',
            ],

            'imei' => [
                'judul' => 'Registrasi IMEI',
                'ringkasan' => 'Informasi pendaftaran perangkat telekomunikasi yang dibawa dari luar negeri.',
                'poin' => [
                    'Siapkan paspor dan boarding pass.',
                    'Siapkan perangkat yang akan didaftarkan.',
                    'Sampaikan data perangkat sesuai prosedur pendaftaran.',
                    'Ikuti proses registrasi melalui petugas atau kanal resmi.',
                ],
                'catatan' => 'Registrasi IMEI mengikuti ketentuan yang berlaku. Ketentuan dan batas pembebasan dapat berubah.',
            ],

            'info-lainnya' => [
                'judul' => 'Info Lainnya',
                'ringkasan' => 'Informasi peraturan, kurs pajak, dan layanan kepabeanan lainnya.',
                'poin' => [
                    'Periksa informasi peraturan kepabeanan terbaru.',
                    'Lihat kurs pajak yang berlaku.',
                    'Cari informasi layanan kepabeanan sesuai kebutuhan.',
                    'Gunakan situs resmi Bea Cukai untuk memperoleh informasi terbaru.',
                ],
                'catatan' => 'Pastikan informasi yang digunakan berasal dari sumber resmi dan masih berlaku.',
            ],
        ];

        if (!isset($dataLayanan[$slug])) {
            abort(404);
        }

        return view('layanan.detail', [
            'layanan' => $dataLayanan[$slug],
            'semuaLayanan' => $dataLayanan,
            'slugAktif' => $slug,
        ]);
    }
}
