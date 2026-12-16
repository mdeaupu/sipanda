<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\AsDecimalString;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Disease extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code', 'name', 'affected_part', 'causes', 'description',
        'general_handling', 'urgency_level', 'is_active', 'is_red_flag',
    ];

    #[Fillable([
        'code', 'name', 'affected_part', 'causes', 'description',
        'general_handling', 'urgency_level', 'is_active', 'is_red_flag',
    ])]
    protected $casts = [
        'is_active' => 'boolean',
        'is_red_flag' => 'boolean',
    ];

    public function diseaseSymptomRules(): HasMany
    {
        return $this->hasMany(DiseaseSymptomRule::class);
    }

    public function logicRules(): HasMany
    {
        return $this->hasMany(LogicRule::class);
    }

    public function diagnosisResults(): HasMany
    {
        return $this->hasMany(DiagnosisResult::class);
    }
}
