<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kos extends Model
{
    use HasFactory;

    protected $table = 'kos';

    protected $fillable = [
        'user_id',
        'nama_kos',
        'slug',
        'tipe',
        'harga_per_bulan',
        'lokasi',
        'kota',
        'alamat_lengkap',
        'fasilitas',
        'jumlah_kamar_tersedia',
        'kontak_wa',
        'deskripsi',
        'foto',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['q'] ?? null, function (Builder $q, string $keyword) {
                $q->where(function (Builder $sub) use ($keyword) {
                    $sub->where('nama_kos', 'like', "%{$keyword}%")
                        ->orWhere('lokasi', 'like', "%{$keyword}%")
                        ->orWhere('alamat_lengkap', 'like', "%{$keyword}%")
                        ->orWhere('fasilitas', 'like', "%{$keyword}%");
                });
            })
            ->when($filters['lokasi'] ?? null, function (Builder $q, string $lokasi) {
                $q->where(function (Builder $sub) use ($lokasi) {
                    $sub->where('lokasi', 'like', "%{$lokasi}%")
                        ->orWhere('kota', 'like', "%{$lokasi}%");
                });
            })
            ->when($filters['tipe'] ?? null, function (Builder $q, string $tipe) {
                if (in_array($tipe, ['Putra', 'Putri', 'Campur'], true)) {
                    $q->where('tipe', $tipe);
                }
            })
            ->when($filters['harga_min'] ?? null, function (Builder $q, $min) {
                if (is_numeric($min)) {
                    $q->where('harga_per_bulan', '>=', (int) $min);
                }
            })
            ->when($filters['harga_max'] ?? null, function (Builder $q, $max) {
                if (is_numeric($max)) {
                    $q->where('harga_per_bulan', '<=', (int) $max);
                }
            });
    }

    public function getFotoUrlAttribute(): string
    {
        if ($this->foto && str_starts_with($this->foto, 'http')) {
            return $this->foto;
        }

        if ($this->foto) {
            return asset('storage/' . $this->foto);
        }

        return 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=800&q=80';
    }
}
