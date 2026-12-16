<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogicRuleCondition extends Model
{
    use HasFactory;

    protected $fillable = [
        'logic_rule_id', 'symptom_id', 'position', 'operator',
    ];

    #[Fillable([
        'logic_rule_id', 'symptom_id', 'position', 'operator',
    ])]
    protected $casts = [
        'position' => 'integer',
    ];

    public function logicRule(): BelongsTo
    {
        return $this->belongsTo(LogicRule::class);
    }

    public function symptom(): BelongsTo
    {
        return $this->belongsTo(Symptom::class);
    }
}
