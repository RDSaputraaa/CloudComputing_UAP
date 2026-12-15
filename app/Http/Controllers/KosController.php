<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class KosController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'lokasi', 'tipe', 'harga_min', 'harga_max', 'sort']);

        $query = Kos::query()->filter($filters);

        match ($filters['sort'] ?? 'terbaru') {
            'termurah' => $query->orderBy('harga_per_bulan', 'asc'),
            'termahal' => $query->orderBy('harga_per_bulan', 'desc'),
            default => $query->latest(),
        };

        $kosList = $query->paginate(9)->withQueryString();

        return view('kos.index', compact('kosList', 'filters'));
    }

    public function show(Kos $kos): View
    {
        return view('kos.show', compact('kos'));
    }

    public function manage(): View
    {
        $kosList = Kos::where('user_id', Auth::id())->latest()->paginate(10);

        return view('kos.manage', compact('kosList'));
    }

    public function create(): View
    {
        return view('kos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateKos($request);
        $data['user_id'] = Auth::id();
        $data['slug'] = Str::slug($data['nama_kos']) . '-' . Str::random(5);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('kos', 'public');
        }

        Kos::create($data);

        return redirect()->route('kos.manage')->with('success', 'Data kos berhasil ditambahkan.');
    }

    public function edit(Kos $kos): View
    {
        abort_if($kos->user_id !== Auth::id(), 403);

        return view('kos.edit', compact('kos'));
    }

    public function update(Request $request, Kos $kos): RedirectResponse
    {
        abort_if($kos->user_id !== Auth::id(), 403);

        $data = $this->validateKos($request);

        if ($request->hasFile('foto')) {
            if ($kos->foto && ! str_starts_with($kos->foto, 'http')) {
                Storage::disk('public')->delete($kos->foto);
            }
            $data['foto'] = $request->file('foto')->store('kos', 'public');
        }

        $kos->update($data);

        return redirect()->route('kos.manage')->with('success', 'Data kos berhasil diperbarui.');
    }

    public function destroy(Kos $kos): RedirectResponse
    {
        abort_if($kos->user_id !== Auth::id(), 403);

        if ($kos->foto && ! str_starts_with($kos->foto, 'http')) {
            Storage::disk('public')->delete($kos->foto);
        }

        $kos->delete();

        return redirect()->route('kos.manage')->with('success', 'Data kos berhasil dihapus.');
    }

    private function validateKos(Request $request): array
    {
        return $request->validate([
            'nama_kos' => ['required', 'string', 'max:255'],
            'tipe' => ['required', 'in:Putra,Putri,Campur'],
            'harga_per_bulan' => ['required', 'integer', 'min:100000'],
            'lokasi' => ['required', 'string', 'max:255'],
            'kota' => ['required', 'string', 'max:100'],
            'alamat_lengkap' => ['required', 'string'],
            'fasilitas' => ['required', 'string'],
            'jumlah_kamar_tersedia' => ['required', 'integer', 'min:0'],
            'kontak_wa' => ['required', 'string', 'max:30'],
            'deskripsi' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ]);
    }
}
