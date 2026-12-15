<?php

declare(strict_types=1);

namespace App\DTO\ExpertSystem;

readonly class EvidenceDto
{
    public function __construct(
        public string $symptomCode,
        public string $symptomName,
        public float $cfUser,
        public float $cfRule,
        public float $cfEvidence,
        public string $evidenceType, // 'supporting' | 'opposing'
        public int $combinePosition,
        public ?float $combinedCfAfter = null,
    ) {}
}
