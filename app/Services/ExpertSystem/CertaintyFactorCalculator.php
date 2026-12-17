<?php

declare(strict_types=1);

namespace App\Services\ExpertSystem;

readonly class CertaintyFactorCalculator
{
    private const float EPSILON = 1e-9;

    public function calculateEvidence(float $cfUser, float $cfRule): float
    {
        return $cfUser * $cfRule;
    }

    public function combinePositive(float $cf1, float $cf2): float
    {
        return $cf1 + $cf2 * (1.0 - $cf1);
    }

    public function combineNegative(float $cf1, float $cf2): float
    {
        return $cf1 + $cf2 * (1.0 + $cf1);
    }

    public function combineMixed(float $cf1, float $cf2): float
    {
        $denominator = 1.0 - min(abs($cf1), abs($cf2));

        if (! is_finite($denominator) || abs($denominator) < self::EPSILON) {
            return 0.0;
        }

        $result = ($cf1 + $cf2) / $denominator;

        if (! is_finite($result)) {
            return 0.0;
        }

        return $result;
    }

    /**
     * @param  list<float>  $evidences  Urutan sudah ditentukan (deterministik)
     * @return list<float> Hasil combined_cf_after setiap langkah
     */
    public function combineAll(array $evidences): array
    {
        if (count($evidences) === 0) {
            return [];
        }

        $results = [$evidences[0]];
        $current = $evidences[0];

        for ($i = 1; $i < count($evidences); $i++) {
            $next = $evidences[$i];

            if ($current > 0 && $next > 0) {
                $current = $this->combinePositive($current, $next);
            } elseif ($current < 0 && $next < 0) {
                $current = $this->combineNegative($current, $next);
            } else {
                $current = $this->combineMixed($current, $next);
            }

            $results[] = $current;
        }

        return $results;
    }

    public function finalize(float $value): float
    {
        return round($value, 6);
    }
}
