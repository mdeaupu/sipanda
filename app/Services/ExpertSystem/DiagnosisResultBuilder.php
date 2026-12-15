<?php

declare(strict_types=1);

namespace App\Services\ExpertSystem;

use App\Models\Symptom;
use App\DTO\ExpertSystem\EvidenceDto;
use App\DTO\ExpertSystem\DiagnosisResultDto;

readonly class DiagnosisResultBuilder
{
    /**
     * @param list<array{disease: \App\Models\Disease, final_cf: float, evidence: list<EvidenceDto>, combine_steps: list<float>}> $results
     * @param list<array{rule_code: string, rule_type: string, matched: bool, trace: array}> $logicTrace
     * @return list<DiagnosisResultDto>
     */
    public function build(array $results, array $logicTrace): array
    {
        $dtos = [];

        foreach ($results as $result) {
            $disease = $result['disease'];
            $finalCf = $result['final_cf'];
            $evidence = $result['evidence'];

            $supporting = array_filter($evidence, fn (EvidenceDto $e): bool => $e->evidenceType === 'supporting');
            $opposing = array_filter($evidence, fn (EvidenceDto $e): bool => $e->evidenceType === 'opposing');

            $hasSupporting = count($supporting) > 0;
            $hasOpposing = count($opposing) > 0;

            if ($finalCf > 0) {
                $resultStatus = $hasSupporting ? 'matched' : 'opposed';
            } elseif ($finalCf < 0) {
                $resultStatus = 'opposed';
            } else {
                $resultStatus = 'no_match';
            }

            $redFlagWarning = null;
            if ($disease->is_red_flag && ($hasSupporting || $hasOpposing)) {
                $redFlagWarning = sprintf(
                    'Peringatan medis: %s terdeteksi sebagai kondisi serius. Segera cari pertolongan dokter.',
                    $disease->name
                );
            }

            $dtos[] = new DiagnosisResultDto(
                diseaseCode: $disease->code,
                diseaseName: $disease->name,
                finalCf: $finalCf,
                ranking: 0, // akan di-set oleh urutan akhir
                resultStatus: $resultStatus,
                evidenceTrace: array_values($evidence),
                logicTrace: $logicTrace,
                isRedFlag: $disease->is_red_flag,
                redFlagWarning: $redFlagWarning,
            );
        }

        // Urutkan deterministik: final_cf DESC, tie-breaker disease.code ASC
        usort($dtos, function (DiagnosisResultDto $a, DiagnosisResultDto $b): int {
            if (($b->finalCf <=> $a->finalCf) !== 0) {
                return $b->finalCf <=> $a->finalCf;
            }
            return strcmp($a->diseaseCode, $b->diseaseCode);
        });

        // Set ranking
        foreach ($dtos as $index => $dto) {
            $dtos[$index] = new DiagnosisResultDto(
                diseaseCode: $dto->diseaseCode,
                diseaseName: $dto->diseaseName,
                finalCf: $dto->finalCf,
                ranking: $index + 1,
                resultStatus: $dto->resultStatus,
                evidenceTrace: $dto->evidenceTrace,
                logicTrace: $dto->logicTrace,
                isRedFlag: $dto->isRedFlag,
                redFlagWarning: $dto->redFlagWarning,
            );
        }

        return $dtos;
    }

    public function formatPercentage(float $cf): string
    {
        return sprintf('%.2f%%', max(0.0, $cf) * 100);
    }
}
