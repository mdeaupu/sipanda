<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsultationLogicRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'consultation_id', 'logic_rule_id', 'rule_code_snapshot',
        'rule_type_snapshot', 'matched', 'trace_snapshot',
    ];

    #[Fillable([
        'consultation_id', 'logic_rule_id', 'rule_code_snapshot',
        'rule_type_snapshot', 'matched', 'trace_snapshot',
    ])]
    protected $casts = [
        'matched' => 'boolean',
        'trace_snapshot' => 'array',
    ];

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }

    public function logicRule(): BelongsTo
    {
        return $this->belongsTo(LogicRule::class);
    }
}
