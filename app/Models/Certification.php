<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certification extends Model
{
    use HasFactory;

    protected $table = 'certifications';

    protected $fillable = [
        'talent_profile_id',
        'nama_sertifikat',
        'penerbit',
        'tanggal_terbit',
        'tanggal_kedaluwarsa',
        'credential_id',
        'credential_url',
        'file_sertifikat',
    ];

    protected $casts = [
        'tanggal_terbit' => 'date',
        'tanggal_kedaluwarsa' => 'date',
    ];

    public function talentProfile(): BelongsTo
    {
        return $this->belongsTo(TalentProfile::class);
    }
}
