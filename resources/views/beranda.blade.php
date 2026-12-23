<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bea Cukai Halim Perdanakusuma</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-sky-50 text-gray-800">

    {{-- Navbar --}}
    <nav class="bg-white shadow-sm px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo-beacukai.png') }}"
                alt="Logo Bea Cukai" class="h-10 w-auto object-contain">
            <div>
                <p class="font-bold text-sm leading-tight">KEMENTERIAN KEUANGAN</p>
                <p class="text-xs text-gray-600">BEA CUKAI HALIM PERDANAKUSUMA</p>
            </div>
        </div>

        <div class="hidden md:flex items-center gap-6 text-sm font-medium">
            <a href="{{ route('beranda') }}" class="hover:text-sky-600">Beranda</a>
            <a href="#layanan" class="hover:text-sky-600">Layanan</a>
            <a href="#informasi" class="hover:text-sky-600">Informasi</a>
            <a href="#faq" class="hover:text-sky-600">FAQ</a>
            <a href="#kontak" class="bg-sky-500 text-white px-4 py-2 rounded-lg hover:bg-sky-600">
                Kontak Kami
            </a>
        </div>
    </nav>

    {{-- Hero Section --}}
    <section class="text-white py-16 px-6 bg-cover bg-center"
        style="background-image: linear-gradient(90deg, rgba(12, 74, 110, 0.88) 0%, rgba(2, 132, 199, 0.82) 100%), url('{{ asset('images/gedung-bc.jpg') }}');">

        <div class="max-w-4xl mx-auto">
            <h1 class="text-2xl md:text-3xl font-bold mb-6">
                Top Pencarian: Cek IMEI
            </h1>

            <form action="{{ route('cari') }}" method="GET"
                class="flex flex-col md:flex-row gap-3">

                <input type="text" name="q" value="{{ old('q') }}"
                    placeholder="Cek IMEI, Cek Aju, Status Tiket, Barang Kiriman, Kurs..."
                    class="flex-1 px-4 py-3 rounded-lg text-gray-800 focus:outline-none">

                <button type="submit"
                    class="bg-amber-500 hover:bg-amber-600 text-white font-semibold px-8 py-3 rounded-lg">
                    Cari
                </button>
            </form>

            @if (session('hasil_cari'))
                <div class="mt-4 bg-white/20 backdrop-blur px-4 py-3 rounded-lg text-sm">
                    {{ session('hasil_cari') }}
                </div>
            @endif

            <p class="text-sm mt-3 text-sky-100">
                Ketik "help" untuk lihat contoh!
            </p>
        </div>
    </section>

    {{-- 6 Kartu Layanan --}}
    <section id="layanan" class="bg-slate-100 px-6 py-12">
        <div class="max-w-6xl mx-auto">

            <div class="mb-8 text-center">
                <span class="text-xs font-semibold uppercase tracking-wider text-amber-600">
                    Pelayanan
                </span>
                <h2 class="text-2xl font-bold text-sky-950 mt-1">
                    Informasi Layanan
                </h2>
                <p class="text-gray-600 text-sm mt-2">
                    Pilih layanan untuk melihat informasi lebih lengkap.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                @foreach ($layanan as $item)
                    <a href="{{ route('layanan.detail', $item['slug']) }}"
                        class="block bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-md hover:border-amber-400 transition">

                        <h2 class="text-amber-600 font-bold text-lg mb-2">
                            {{ $item['judul'] }}
                        </h2>

                        <p class="text-gray-600 text-sm leading-relaxed">
                            {{ $item['deskripsi'] }}
                        </p>

                        <p class="text-sky-600 text-sm font-semibold mt-5">
                            Lihat Detail →
                        </p>
                    </a>
                @endforeach

            </div>
        </div>
    </section>

    {{-- Seksi Informasi Singkat --}}
    <section id="informasi" class="max-w-6xl mx-auto px-6 py-12">
        <div class="bg-white rounded-2xl shadow-sm border border-sky-100 p-6 md:p-8">

            <span class="text-xs font-semibold uppercase tracking-wider text-amber-600">
                Informasi Layanan
            </span>

            <h2 class="text-2xl font-bold text-sky-950 mt-1 mb-3">
                Bea Cukai Halim Perdanakusuma
            </h2>

            <p class="text-gray-600 text-sm md:text-base leading-relaxed mb-6">
                Layanan kepabeanan dan cukai untuk penumpang internasional,
                barang kiriman, barang pindahan, serta registrasi perangkat
                telekomunikasi (IMEI) di wilayah kerja Kantor Bea Cukai Halim
                Perdanakusuma.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">

                <div class="bg-sky-50/80 rounded-xl p-4 border border-sky-100">
                    <p class="font-semibold text-sky-900">Jam Operasional</p>
                    <p class="text-gray-600 mt-1">
                        Senin-Jumat (jam kantor) dan layanan operasional bandara
                        sesuai jadwal penerbangan.
                    </p>
                </div>

                <div class="bg-sky-50/80 rounded-xl p-4 border border-sky-100">
                    <p class="font-semibold text-sky-900">Pencarian Cepat</p>
                    <p class="text-gray-600 mt-1">
                        Gunakan kolom pencarian di atas untuk cek IMEI,
                        nomor aju, barang kiriman, atau ketik
                        <span class="font-semibold text-sky-800">"help"</span>.
                    </p>
                </div>

                <div class="bg-sky-50/80 rounded-xl p-4 border border-sky-100">
                    <p class="font-semibold text-sky-900">Waspada Penipuan</p>
                    <p class="text-gray-600 mt-1">
                        Pembayaran resmi dilakukan melalui mekanisme
                        pembayaran negara, bukan transfer ke rekening pribadi.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- Seksi FAQ --}}
    <section id="faq" class="max-w-6xl mx-auto px-6 py-12">

        <div class="mb-6">
            <span class="text-xs font-semibold uppercase tracking-wider text-amber-600">
                Pertanyaan Umum
            </span>
            <h2 class="text-2xl font-bold text-sky-950 mt-1">FAQ</h2>
        </div>

        <div class="space-y-4">

            <div class="bg-white rounded-xl shadow-sm border border-sky-100 p-5">
                <h3 class="font-semibold text-sky-950">
                    Bagaimana cara mengecek status IMEI atau barang kiriman?
                </h3>
                <p class="text-gray-600 text-sm mt-2">
                    Masukkan kata kunci atau nomor yang ingin dicek pada
                    kolom pencarian di bagian atas halaman, lalu klik tombol Cari.
                </p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-sky-100 p-5">
                <h3 class="font-semibold text-sky-950">
                    Apakah ada biaya admin lewat chat atau nomor pribadi?
                </h3>
                <p class="text-gray-600 text-sm mt-2">
                    Tidak. Berhati-hatilah terhadap pihak yang mengatasnamakan
                    petugas Bea Cukai dan meminta transfer dana ke rekening perorangan.
                </p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-sky-100 p-5">
                <h3 class="font-semibold text-sky-950">
                    Di mana saya bisa melihat detail tiap layanan?
                </h3>
                <p class="text-gray-600 text-sm mt-2">
                    Pilih salah satu kartu layanan pada bagian Layanan
                    untuk membuka halaman penjelasan masing-masing layanan.
                </p>
            </div>

        </div>
    </section>

    {{-- Footer --}}
    <footer id="kontak" class="bg-sky-950 text-sky-100 mt-8">

        <div class="max-w-5xl mx-auto px-6 py-12 grid grid-cols-1 md:grid-cols-2 gap-8">

            <div>
                <p class="text-amber-400 text-xs font-semibold uppercase tracking-wider">
                    Kontak Kami
                </p>

                <h2 class="text-xl font-bold text-white mt-1 mb-3">
                    Bea Cukai Halim Perdanakusuma
                </h2>

                <p class="text-sm text-sky-200 leading-relaxed">
                    Kawasan Bandar Udara Halim Perdanakusuma,
                    Jakarta Timur, DKI Jakarta.
                </p>
            </div>

            <div class="text-sm space-y-2 md:text-right">
                <p class="font-semibold text-white">Navigasi</p>

                <div class="flex flex-wrap md:justify-end gap-4 text-sky-200">
                    <a href="{{ route('beranda') }}" class="hover:text-amber-400">Beranda</a>
                    <a href="#layanan" class="hover:text-amber-400">Layanan</a>
                    <a href="#informasi" class="hover:text-amber-400">Informasi</a>
                    <a href="#faq" class="hover:text-amber-400">FAQ</a>
                </div>
            </div>

        </div>

        <div class="border-t border-sky-900 py-4 px-6 text-center text-xs text-sky-300">
            &copy; {{ date('Y') }} Bea Cukai Halim Perdanakusuma - Proyek PKL.
        </div>

    </footer>

</body>
</html>
