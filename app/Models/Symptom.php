<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Symptom extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code', 'name', 'description', 'question', 'is_active', 'is_red_flag',
    ];

    #[Fillable([
        'code', 'name', 'description', 'question', 'is_active', 'is_red_flag',
    ])]
    protected $casts = [
        'is_active' => 'boolean',
        'is_red_flag' => 'boolean',
    ];

    public function diseaseSymptomRules(): HasMany
    {
        return $this->hasMany(DiseaseSymptomRule::class);
    }

    public function logicRuleConditions(): HasMany
    {
        return $this->hasMany(LogicRuleCondition::class);
    }
}
