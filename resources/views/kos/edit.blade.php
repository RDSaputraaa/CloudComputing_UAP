@extends('layouts.app')

@section('title', 'Edit Kos - KosFinder')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('kos.manage') }}" class="text-sm text-indigo-600 hover:underline">&larr; Kembali ke Kelola Kos</a>
            <h1 class="text-2xl font-bold text-slate-900 mt-2">Edit Kos: {{ $kos->nama_kos }}</h1>
        </div>

        <form action="{{ route('kos.update', $kos) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-6">
            @csrf
            @method('PUT')
            @include('kos._form', ['kos' => $kos])

            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('kos.manage') }}" class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">Perbarui Kos</button>
            </div>
        </form>
    </div>
@endsection
