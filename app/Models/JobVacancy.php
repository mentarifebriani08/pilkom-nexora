<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class JobVacancy extends Model
{
    use HasFactory;

    protected $table = 'job_vacancies';

    protected $fillable = [
        'company_id',
        'judul_lowongan',
        'deskripsi',
        'kualifikasi',
        'jenis_pekerjaan',
        'lokasi',
        'tanggal_publikasi',
        'batas_lamaran',
        'status',
        'status_verifikasi',
        'catatan_verifikasi',
    ];

    protected $casts = [
        'tanggal_publikasi' => 'date',
        'batas_lamaran' => 'date',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function vacancyCompetencies(): HasMany
    {
        return $this->hasMany(VacancyCompetency::class);
    }

    public function competencies(): BelongsToMany
    {
        return $this->belongsToMany(
            Competency::class,
            'vacancy_competencies'
        )->withPivot('required_level', 'is_mandatory')
         ->withTimestamps();
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }
}