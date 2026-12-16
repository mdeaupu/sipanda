<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'public_id', 'user_id', 'session_token_hash', 'display_name', 'age',
        'status', 'knowledge_base_snapshot', 'consulted_at',
    ];

    #[Fillable([
        'public_id', 'user_id', 'session_token_hash', 'display_name', 'age',
        'status', 'knowledge_base_snapshot', 'consulted_at',
    ])]
    protected $casts = [
        'age' => 'integer',
        'knowledge_base_snapshot' => 'array',
        'consulted_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function consultationSymptoms(): HasMany
    {
        return $this->hasMany(ConsultationSymptom::class);
    }

    public function diagnosisResults(): HasMany
    {
        return $this->hasMany(DiagnosisResult::class);
    }

    public function consultationLogicRules(): HasMany
    {
        return $this->hasMany(ConsultationLogicRule::class);
    }
}
