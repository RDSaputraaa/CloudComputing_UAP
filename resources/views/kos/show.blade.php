@extends('layouts.app')

@section('title', $kos->nama_kos . ' - KosFinder')

@section('content')
    <div class="mb-6">
        <a href="{{ route('kos.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; Kembali ke daftar kos</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm grid grid-cols-1 lg:grid-cols-2">
        <div class="h-72 lg:h-auto bg-slate-200">
            <img src="{{ $kos->foto_url }}" alt="{{ $kos->nama_kos }}" class="w-full h-full object-cover">
        </div>

        <div class="p-6 sm:p-8 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                        {{ $kos->tipe === 'Putri' ? 'bg-pink-100 text-pink-700' : ($kos->tipe === 'Putra' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700') }}">
                        Kos {{ $kos->tipe }}
                    </span>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                        {{ $kos->jumlah_kamar_tersedia }} Kamar Tersedia
                    </span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mb-2">{{ $kos->nama_kos }}</h1>
                <p class="text-slate-600 text-sm mb-4">{{ $kos->lokasi }}, {{ $kos->kota }}</p>

                <div class="text-2xl font-bold text-indigo-600 mb-6">
                    Rp {{ number_format($kos->harga_per_bulan, 0, ',', '.') }}
                    <span class="text-sm font-normal text-slate-500">/ bulan</span>
                </div>

                <div class="space-y-4 text-sm text-slate-700">
                    <div>
                        <h3 class="font-semibold text-slate-900 mb-1">Alamat Lengkap</h3>
                        <p>{{ $kos->alamat_lengkap }}</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-900 mb-1">Fasilitas</h3>
                        <div class="flex flex-wrap gap-2 mt-1">
                            @foreach (array_map('trim', explode(',', $kos->fasilitas)) as $fasilitas)
                                @if ($fasilitas !== '')
                                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs">{{ $fasilitas }}</span>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    @if ($kos->deskripsi)
                        <div>
                            <h3 class="font-semibold text-slate-900 mb-1">Deskripsi</h3>
                            <p class="leading-relaxed">{{ $kos->deskripsi }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4">
                <div class="text-xs text-slate-500">
                    Dikelola oleh <span class="font-semibold text-slate-700">{{ $kos->user->name }}</span>
                </div>
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $kos->kontak_wa) }}?text={{ urlencode('Halo, saya tertarik dengan ' . $kos->nama_kos . ' di KosFinder.') }}"
                   target="_blank" rel="noopener"
                   class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm">
                    Hubungi via WhatsApp
                </a>
            </div>
        </div>
    </div>
@endsection
