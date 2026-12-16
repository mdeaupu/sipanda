<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsultationSymptom extends Model
{
    use HasFactory;

    protected $fillable = [
        'consultation_id', 'symptom_id', 'user_cf',
        'symptom_code_snapshot', 'symptom_name_snapshot',
    ];

    #[Fillable([
        'consultation_id', 'symptom_id', 'user_cf',
        'symptom_code_snapshot', 'symptom_name_snapshot',
    ])]
    protected $casts = [
        'user_cf' => 'decimal:3',
    ];

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }

    public function symptom(): BelongsTo
    {
        return $this->belongsTo(Symptom::class);
    }
}
