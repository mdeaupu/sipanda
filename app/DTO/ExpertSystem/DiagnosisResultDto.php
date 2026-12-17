<?php

declare(strict_types=1);

namespace App\DTO\ExpertSystem;

readonly class DiagnosisResultDto
{
    /**
     * @param  list<EvidenceDto>  $evidenceTrace
     * @param  list<array<string, mixed>>  $logicTrace
     */
    public function __construct(
        public string $diseaseCode,
        public string $diseaseName,
        public float $finalCf,
        public int $ranking,
        public string $resultStatus,
        public array $evidenceTrace,
        public array $logicTrace,
        public bool $isRedFlag,
        public ?string $redFlagWarning = null,
    ) {}
}
