<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'nis_nim',
        'no_hp',
        'foto', // baris baru: mengizinkan kolom foto diisi
    ];

    // Selalu sertakan foto_url pada data yang dikirim ke Vue (index, edit, AJAX)
    protected $appends = ['foto_url'];

    /**
     * URL lengkap foto agar dapat dibuka browser.
     * Storage::url() mengikuti APP_URL, jadi tetap benar walau aplikasi
     * berada di subfolder seperti /AprionSaputra/public.
     */
    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? Storage::disk('public')->url($this->foto) : null;
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}