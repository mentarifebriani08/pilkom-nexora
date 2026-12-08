<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TalentMatch extends Model
{
    use HasFactory;

    protected $table = 'talent_matches';

    // Tabel tidak memiliki created_at.
    const CREATED_AT = null;

    protected $fillable = [
        'user_id',
        'job_vacancy_id',
        'match_score',
        'match_status',
        'matched_at',
    ];

    protected $casts = [
        'match_score' => 'decimal:2',
        'matched_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jobVacancy(): BelongsTo
    {
        return $this->belongsTo(JobVacancy::class);
    }
}
