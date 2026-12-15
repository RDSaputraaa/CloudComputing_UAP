@extends('layouts.app')

@section('title', 'Cari Kos Nyaman - KosFinder')

@section('content')
    <div class="bg-gradient-to-r from-indigo-600 to-blue-600 rounded-2xl p-6 sm:p-8 text-white mb-8 shadow-sm">
        <h1 class="text-2xl sm:text-3xl font-bold mb-2">Temukan Kos Impianmu</h1>
        <p class="text-indigo-100 text-sm sm:text-base mb-6">
            Cari dan filter kos berdasarkan lokasi, harga per bulan, dan tipe hunian.
        </p>

        <form action="{{ route('kos.index') }}" method="GET" class="bg-white rounded-xl p-4 text-slate-800 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 shadow">
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Kata Kunci</label>
                <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nama kos / fasilitas..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Lokasi</label>
                <input type="text" name="lokasi" value="{{ $filters['lokasi'] ?? '' }}" placeholder="Contoh: Rajabasa"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Tipe Kos</label>
                <select name="tipe" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">Semua Tipe</option>
                    @foreach (['Putra', 'Putri', 'Campur'] as $tipe)
                        <option value="{{ $tipe }}" @selected(($filters['tipe'] ?? '') === $tipe)>{{ $tipe }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Harga Min (Rp)</label>
                <input type="number" name="harga_min" value="{{ $filters['harga_min'] ?? '' }}" placeholder="500000" step="50000"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Harga Max (Rp)</label>
                <input type="number" name="harga_max" value="{{ $filters['harga_max'] ?? '' }}" placeholder="1500000" step="50000"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg text-sm">
                    Filter
                </button>
                <a href="{{ route('kos.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium py-2 px-3 rounded-lg text-sm">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <p class="text-sm text-slate-600">
            Menampilkan <span class="font-semibold text-slate-900">{{ $kosList->total() }}</span> kos tersedia
        </p>
        <form action="{{ route('kos.index') }}" method="GET" class="flex items-center gap-2 text-sm">
            @foreach (request()->except('sort', 'page') as $key => $val)
                <input type="hidden" name="{{ $key }}" value="{{ $val }}">
            @endforeach
            <label for="sort" class="text-slate-600">Urutkan:</label>
            <select name="sort" id="sort" onchange="this.form.submit()" class="rounded-lg border border-slate-300 px-3 py-1.5 bg-white">
                <option value="terbaru" @selected(($filters['sort'] ?? 'terbaru') === 'terbaru')>Terbaru</option>
                <option value="termurah" @selected(($filters['sort'] ?? '') === 'termurah')>Harga Termurah</option>
                <option value="termahal" @selected(($filters['sort'] ?? '') === 'termahal')>Harga Termahal</option>
            </select>
        </form>
    </div>

    @if ($kosList->isEmpty())
        <div class="bg-white rounded-xl border border-slate-200 p-12 text-center">
            <p class="text-slate-600 font-medium mb-2">Tidak ada kos yang sesuai dengan filter Anda.</p>
            <a href="{{ route('kos.index') }}" class="text-indigo-600 hover:underline text-sm">Reset semua filter</a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($kosList as $kos)
                <a href="{{ route('kos.show', $kos->slug) }}" class="group bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                    <div class="relative h-48 bg-slate-200 overflow-hidden">
                        <img src="{{ $kos->foto_url }}" alt="{{ $kos->nama_kos }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-xs font-semibold
                            {{ $kos->tipe === 'Putri' ? 'bg-pink-100 text-pink-700' : ($kos->tipe === 'Putra' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700') }}">
                            Kos {{ $kos->tipe }}
                        </span>
                        <span class="absolute bottom-3 right-3 px-2.5 py-1 rounded-lg bg-slate-900/75 text-white text-xs font-medium">
                            {{ $kos->jumlah_kamar_tersedia }} kamar tersedia
                        </span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <h2 class="font-bold text-lg text-slate-900 group-hover:text-indigo-600 mb-1">{{ $kos->nama_kos }}</h2>
                            <p class="text-sm text-slate-500 mb-3">{{ $kos->lokasi }}, {{ $kos->kota }}</p>
                            <p class="text-xs text-slate-600 line-clamp-2 mb-4">{{ $kos->fasilitas }}</p>
                        </div>
                        <div class="pt-3 border-t border-slate-100 flex items-baseline justify-between">
                            <div>
                                <span class="text-lg font-bold text-indigo-600">Rp {{ number_format($kos->harga_per_bulan, 0, ',', '.') }}</span>
                                <span class="text-xs text-slate-500">/ bulan</span>
                            </div>
                            <span class="text-xs font-semibold text-indigo-600">Lihat Detail &rarr;</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $kosList->links() }}
        </div>
    @endif
@endsection
