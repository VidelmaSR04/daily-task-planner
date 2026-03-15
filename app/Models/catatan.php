<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Catatan extends Model
{
    use HasFactory;

    protected $table = 'catatan';

    protected $fillable = [
        'user_id',
        'judul',
        'isi',
        'kategori',
        'pinned',
    ];

    protected $casts = [
        'pinned' => 'boolean',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scope: milik user login
    public function scopeMilikSaya($query)
    {
        return $query->where('user_id', auth()->id());
    }

    // Warna card berdasarkan kategori
    public static function warna($kategori)
    {
        return match($kategori) {
            'Pribadi'    => ['bg' => '#fff9c4', 'border' => 'border-yellow-200/50', 'badge' => 'bg-yellow-400/20 text-yellow-800', 'divider' => 'border-yellow-300/50'],
            'Pekerjaan'  => ['bg' => '#e3f2fd', 'border' => 'border-blue-200/50',   'badge' => 'bg-blue-400/20 text-blue-800',   'divider' => 'border-blue-300/50'],
            'Ide Proyek' => ['bg' => '#f3e5f5', 'border' => 'border-purple-200/50', 'badge' => 'bg-purple-400/20 text-purple-800','divider' => 'border-purple-300/50'],
            'Draf Blog'  => ['bg' => '#e8f5e9', 'border' => 'border-green-200/50',  'badge' => 'bg-green-400/20 text-green-800', 'divider' => 'border-green-300/50'],
            default      => ['bg' => '#f8f7f5', 'border' => 'border-slate-200/50',  'badge' => 'bg-slate-400/20 text-slate-800', 'divider' => 'border-slate-300/50'],
        };
    }
}
