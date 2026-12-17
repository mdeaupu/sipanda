<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiagnosisEvidence extends Model
{
    use HasFactory;

    protected $table = 'diagnosis_evidences';

    protected $fillable = [
        'diagnosis_result_id', 'symptom_id', 'symptom_code_snapshot',
        'symptom_name_snapshot', 'cf_user', 'cf_rule_snapshot', 'cf_evidence',
        'combine_position', 'combined_cf_after', 'evidence_type',
    ];

    #[Fillable([
        'diagnosis_result_id', 'symptom_id', 'symptom_code_snapshot',
        'symptom_name_snapshot', 'cf_user', 'cf_rule_snapshot', 'cf_evidence',
        'combine_position', 'combined_cf_after', 'evidence_type',
    ])]
    protected $casts = [
        'cf_user' => 'decimal:3',
        'cf_rule_snapshot' => 'decimal:3',
        'cf_evidence' => 'decimal:6',
        'combine_position' => 'integer',
        'combined_cf_after' => 'decimal:6',
    ];

    public function diagnosisResult(): BelongsTo
    {
        return $this->belongsTo(DiagnosisResult::class);
    }

    public function symptom(): BelongsTo
    {
        return $this->belongsTo(Symptom::class);
    }
}
