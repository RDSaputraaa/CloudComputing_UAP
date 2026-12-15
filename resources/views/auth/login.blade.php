@extends('layouts.app')

@section('title', 'Masuk Pemilik Kos - KosFinder')

@section('content')
    <div class="max-w-md mx-auto bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <h1 class="text-2xl font-bold text-slate-900 mb-1">Masuk Pemilik Kos</h1>
        <p class="text-sm text-slate-600 mb-6">Kelola listing kos Anda dengan mudah.</p>

        <div class="mb-5 rounded-xl bg-indigo-50 border border-indigo-100 p-3 text-xs text-indigo-800">
            <strong>Akun Demo:</strong> Email <code>pemilik@kos.test</code> &bull; Password <code>password</code>
        </div>

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2 text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300">
                    Ingat saya
                </label>
                <a href="{{ route('register') }}" class="text-indigo-600 hover:underline">Belum punya akun?</a>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm">
                Masuk
            </button>
        </form>
    </div>
@endsection
