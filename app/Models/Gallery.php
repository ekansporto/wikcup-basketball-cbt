<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $table = 'tr_galleries';
    protected $primaryKey = 'id_gallery';

    protected $fillable = [
        'id_match',
        'foto',
        'caption',
        'tanggal',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function match()
    {
        return $this->belongsTo(MatchModel::class, 'id_match', 'id_match');
    }

    public function getFotoUrlAttribute(): string
    {
        if ($this->foto) {
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($this->foto) || file_exists(public_path('storage/' . $this->foto))) {
                return asset('storage/' . $this->foto);
            }
            if (file_exists(public_path($this->foto))) {
                return asset($this->foto);
            }
            if (filter_var($this->foto, FILTER_VALIDATE_URL)) {
                return $this->foto;
            }
        }
        return 'data:image/svg+xml;charset=UTF-8,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="400" height="300" viewBox="0 0 400 300"><rect width="400" height="300" fill="#f1f5f9"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#94a3b8" font-family="sans-serif" font-size="14" font-weight="bold">Foto Tidak Tersedia</text></svg>');
    }

    public function getFormattedDateAttribute(): string
    {
        return $this->tanggal ? $this->tanggal->translatedFormat('d F Y') : '';
    }
}
