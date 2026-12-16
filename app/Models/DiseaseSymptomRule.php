<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiseaseSymptomRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'disease_id', 'symptom_id', 'cf_rule', 'source_note', 'is_active',
    ];

    #[Fillable([
        'disease_id', 'symptom_id', 'cf_rule', 'source_note', 'is_active',
    ])]
    protected $casts = [
        'cf_rule' => 'decimal:3',
        'is_active' => 'boolean',
    ];

    public function disease(): BelongsTo
    {
        return $this->belongsTo(Disease::class);
    }

    public function symptom(): BelongsTo
    {
        return $this->belongsTo(Symptom::class);
    }
}
