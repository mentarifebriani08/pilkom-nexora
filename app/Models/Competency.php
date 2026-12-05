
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

    public function talentProfiles(): BelongsToMany
    {
        return $this->belongsToMany(
            TalentProfile::class,
            'talent_competencies'
        )->withPivot('level', 'keterangan')
         ->withTimestamps();
    }

    public function talentCompetencies(): HasMany
    {
        return $this->hasMany(TalentCompetency::class);
    }

    public function vacancyCompetencies(): HasMany
    {
        return $this->hasMany(VacancyCompetency::class);
    }
}
