<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_tugas',
        'tanggal',
        'waktu',
        'kategori',
        'tipe',
        'selesai',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'selesai' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scope: milik user login
    public function scopeMilikSaya($query)
    {
        return $query->where('user_id', auth()->id());
    }

    // Scope: belum selesai
    public function scopeBelumSelesai($query)
    {
        return $query->where('selesai', false);
    }

    // Scope: sudah selesai
    public function scopeSudahSelesai($query)
    {
        return $query->where('selesai', true);
    }

    // Scope: hanya tugas harian
    public function scopeTugas($query)
    {
        return $query->where('tipe', 'tugas');
    }

    // Scope: hanya pengingat/deadline
    public function scopePengingat($query)
    {
        return $query->where('tipe', 'pengingat');
    }
}
