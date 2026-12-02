
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'jenis_talenta',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Memeriksa apakah pengguna adalah Admin Prodi
    public function isAdminProdi(): bool
    {
        return $this->role === 'admin_prodi';
    }

    // Memeriksa apakah pengguna adalah Talenta
    public function isTalenta(): bool
    {
        return $this->role === 'talenta';
    }

    // Memeriksa apakah pengguna adalah Perusahaan
    public function isPerusahaan(): bool
    {
        return $this->role === 'perusahaan';
    }
}
