<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $layanan['judul'] }} - Bea Cukai Halim</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">

    <nav class="bg-slate-900 text-white px-6 py-4">
        <div class="max-w-5xl mx-auto flex justify-between items-center">
            <h1 class="font-bold text-lg">BEA CUKAI HALIM</h1>
            <a href="{{ route('beranda') }}" class="text-sm hover:text-amber-400">
                Kembali ke Beranda
            </a>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-6 py-12">
        <div class="mb-8">
            <p class="text-amber-600 font-semibold text-sm mb-2">
                INFORMASI LAYANAN
            </p>

            <h2 class="text-3xl font-bold text-slate-900 mb-4">
                {{ $layanan['judul'] }}
            </h2>

            <p class="text-slate-600 leading-relaxed">
                {{ $layanan['ringkasan'] }}
            </p>
        </div>

        <section class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm mb-6">
            <h3 class="text-xl font-bold text-slate-900 mb-4">
                Persyaratan dan Prosedur
            </h3>

            <ul class="space-y-3">
                @foreach ($layanan['poin'] as $poin)
                    <li class="flex gap-3 text-slate-600">
                        <span class="text-amber-500 font-bold">•</span>
                        <span>{{ $poin }}</span>
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="bg-sky-50 border border-sky-200 rounded-xl p-6 mb-10">
            <h3 class="font-bold text-slate-900 mb-2">
                Catatan Penting
            </h3>

            <p class="text-slate-700 leading-relaxed">
                {{ $layanan['catatan'] }}
            </p>
        </section>

        <section>
            <h3 class="text-xl font-bold text-slate-900 mb-4">
                Layanan Lainnya
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($semuaLayanan as $slug => $item)
                    @if ($slug !== $slugAktif)
                        <a href="{{ route('layanan.detail', $slug) }}"
                           class="bg-white border border-slate-200 rounded-lg p-4 hover:border-amber-400 hover:shadow-sm transition">

                            <h4 class="font-semibold text-slate-800">
                                {{ $item['judul'] }}
                            </h4>

                            <p class="text-sm text-slate-500 mt-1">
                                Lihat informasi layanan
                            </p>
                        </a>
                    @endif
                @endforeach
            </div>
        </section>
    </main>

    <footer class="bg-slate-900 text-slate-300 text-center py-5 text-sm">
        Bea Cukai Halim Perdanakusuma
    </footer>

</body>
</html>
