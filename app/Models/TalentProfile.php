<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TalentProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nim',
        'program_studi',
        'angkatan',
        'headline',
        'bio',
        'linkedin_url',
        'github_url',
    ];

    // Relasi ke akun pengguna
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke portofolio
    public function portfolios(): HasMany
    {
        return $this->hasMany(Portfolio::class);
    }

    // Relasi ke sertifikasi
    public function certifications(): HasMany
    {
        return $this->hasMany(Certification::class);
    }

    // Relasi ke data kompetensi talenta
    public function talentCompetencies(): HasMany
    {
        return $this->hasMany(TalentCompetency::class);
    }

    // Relasi ke daftar kompetensi melalui tabel pivot
    public function competencies(): BelongsToMany
    {
        return $this->belongsToMany(
            Competency::class,
            'talent_competencies'
        )
        ->withPivot('id', 'level', 'keterangan')
        ->withTimestamps();
    }
}
