@extends('layouts.app')

@section('title', 'Kelola Kos - KosFinder')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Kelola Kos Saya</h1>
            <p class="text-sm text-slate-600">Tambah, ubah, atau hapus listing kos Anda.</p>
        </div>
        <a href="{{ route('kos.create') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm">
            + Tambah Kos Baru
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        @if ($kosList->isEmpty())
            <div class="p-12 text-center text-slate-500 text-sm">
                Belum ada kos yang Anda daftarkan. Klik <strong>+ Tambah Kos Baru</strong> untuk memulai.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
                        <tr>
                            <th class="px-6 py-3 font-semibold">Kos</th>
                            <th class="px-6 py-3 font-semibold">Tipe</th>
                            <th class="px-6 py-3 font-semibold">Lokasi</th>
                            <th class="px-6 py-3 font-semibold">Harga / Bulan</th>
                            <th class="px-6 py-3 font-semibold">Kamar</th>
                            <th class="px-6 py-3 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($kosList as $kos)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $kos->foto_url }}" alt="{{ $kos->nama_kos }}" class="w-12 h-12 rounded-lg object-cover bg-slate-200">
                                        <div>
                                            <a href="{{ route('kos.show', $kos->slug) }}" class="font-semibold text-slate-900 hover:text-indigo-600">
                                                {{ $kos->nama_kos }}
                                            </a>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">{{ $kos->tipe }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $kos->lokasi }}</td>
                                <td class="px-6 py-4 font-semibold text-indigo-600">Rp {{ number_format($kos->harga_per_bulan, 0, ',', '.') }}</td>
                                <td class="px-6 py-4">{{ $kos->jumlah_kamar_tersedia }}</td>
                                <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('kos.edit', $kos) }}" class="px-3 py-1.5 rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100 font-medium text-xs">
                                        Edit
                                    </a>
                                    <form action="{{ route('kos.destroy', $kos) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kos ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 font-medium text-xs">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-slate-100">
                {{ $kosList->links() }}
            </div>
        @endif
    </div>
@endsection
