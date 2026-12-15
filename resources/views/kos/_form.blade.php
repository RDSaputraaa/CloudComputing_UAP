@php
    $editing = isset($kos);
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <div class="sm:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Kos</label>
        <input type="text" name="nama_kos" value="{{ old('nama_kos', $kos->nama_kos ?? '') }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Tipe Kos</label>
        <select name="tipe" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            @foreach (['Putra', 'Putri', 'Campur'] as $tipe)
                <option value="{{ $tipe }}" @selected(old('tipe', $kos->tipe ?? 'Campur') === $tipe)>{{ $tipe }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Harga per Bulan (Rp)</label>
        <input type="number" name="harga_per_bulan" value="{{ old('harga_per_bulan', $kos->harga_per_bulan ?? '') }}" min="100000" step="10000" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Lokasi / Kecamatan</label>
        <input type="text" name="lokasi" value="{{ old('lokasi', $kos->lokasi ?? '') }}" placeholder="Contoh: Gedong Meneng, Rajabasa" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Kota</label>
        <input type="text" name="kota" value="{{ old('kota', $kos->kota ?? 'Bandar Lampung') }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
    </div>

    <div class="sm:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Alamat Lengkap</label>
        <textarea name="alamat_lengkap" rows="2" required
                  class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('alamat_lengkap', $kos->alamat_lengkap ?? '') }}</textarea>
    </div>

    <div class="sm:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Fasilitas (pisahkan dengan koma)</label>
        <input type="text" name="fasilitas" value="{{ old('fasilitas', $kos->fasilitas ?? '') }}" placeholder="WiFi, AC, Kamar Mandi Dalam, Parkir Motor" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Jumlah Kamar Tersedia</label>
        <input type="number" name="jumlah_kamar_tersedia" value="{{ old('jumlah_kamar_tersedia', $kos->jumlah_kamar_tersedia ?? 1) }}" min="0" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Nomor WhatsApp</label>
        <input type="text" name="kontak_wa" value="{{ old('kontak_wa', $kos->kontak_wa ?? '') }}" placeholder="6281234567890" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
    </div>

    <div class="sm:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi (opsional)</label>
        <textarea name="deskripsi" rows="3"
                  class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('deskripsi', $kos->deskripsi ?? '') }}</textarea>
    </div>

    <div class="sm:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Foto Kos (opsional, maks 2MB)</label>
        <input type="file" name="foto" accept="image/*"
               class="w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
        @if ($editing && $kos->foto)
            <p class="text-xs text-slate-500 mt-1">Foto saat ini sudah tersimpan. Unggah file baru jika ingin menggantinya.</p>
        @endif
    </div>
</div>
