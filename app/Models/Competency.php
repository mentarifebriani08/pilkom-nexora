<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Competency extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_kompetensi',
        'kategori',
        'deskripsi',
    ];

    // Relasi kompetensi dengan banyak talenta
    public function talentProfiles(): BelongsToMany
    {
        return $this->belongsToMany(
            TalentProfile::class,
            'talent_competencies'
        )->withPivot('level', 'keterangan')
         ->withTimestamps();
    }

    // Relasi kompetensi dengan data pemetaan talenta
    public function talentCompetencies(): HasMany
    {
        return $this->hasMany(TalentCompetency::class);
    }

    // Relasi kompetensi dengan persyaratan lowongan
    public function vacancyCompetencies(): HasMany
    {
        return $this->hasMany(VacancyCompetency::class);
    }
}
