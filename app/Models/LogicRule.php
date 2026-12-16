<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LogicRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'rule_code', 'rule_type', 'disease_id', 'consequent_is_negated',
        'cf_rule', 'description', 'source_reference', 'is_active',
    ];

    #[Fillable([
        'rule_code', 'rule_type', 'disease_id', 'consequent_is_negated',
        'cf_rule', 'description', 'source_reference', 'is_active',
    ])]
    protected $casts = [
        'cf_rule' => 'decimal:3',
        'consequent_is_negated' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function disease(): BelongsTo
    {
        return $this->belongsTo(Disease::class);
    }

    public function conditions(): HasMany
    {
        return $this->hasMany(LogicRuleCondition::class);
    }

    public function consultationLogicRules(): HasMany
    {
        return $this->hasMany(ConsultationLogicRule::class);
    }
}
