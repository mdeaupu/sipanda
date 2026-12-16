<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DiagnosisResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'consultation_id', 'disease_id', 'disease_code_snapshot',
        'disease_name_snapshot', 'final_cf', 'ranking', 'result_status',
    ];

    #[Fillable([
        'consultation_id', 'disease_id', 'disease_code_snapshot',
        'disease_name_snapshot', 'final_cf', 'ranking', 'result_status',
    ])]
    protected $casts = [
        'final_cf' => 'decimal:6',
        'ranking' => 'integer',
    ];

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }

    public function disease(): BelongsTo
    {
        return $this->belongsTo(Disease::class);
    }

    public function diagnosisEvidences(): HasMany
    {
        return $this->hasMany(DiagnosisEvidence::class);
    }
}
