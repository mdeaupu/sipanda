<?php

declare(strict_types=1);

namespace Tests\Unit\ExpertSystem;

use App\Services\ExpertSystem\CertaintyFactorCalculator;
use PHPUnit\Framework\TestCase;

class CertaintyFactorCalculatorTest extends TestCase
{
    private CertaintyFactorCalculator $calc;

    protected function setUp(): void
    {
        parent::setUp();
        $this->calc = new CertaintyFactorCalculator();
    }

    public function test_single_evidence_returns_evidence_itself(): void
    {
        $result = $this->calc->calculateEvidence(0.8, 1.0);
        $this->assertSameWithFloat(0.8, $result);
    }

    public function test_positive_plus_positive(): void
    {
        $combined = $this->calc->combinePositive(0.6, 0.4);
        $expected = 0.6 + 0.4 * (1.0 - 0.6);
        $this->assertSameWithFloat($expected, $combined);
    }

    public function test_negative_plus_negative(): void
    {
        $combined = $this->calc->combineNegative(-0.6, -0.4);
        $expected = -0.6 + (-0.4) * (1.0 + (-0.6));
        $this->assertSameWithFloat($expected, $combined);
    }

    public function test_positive_plus_negative_mixed(): void
    {
        $combined = $this->calc->combineMixed(0.8, -0.4);
        $expected = (0.8 + (-0.4)) / (1.0 - min(abs(0.8), abs(-0.4)));
        $this->assertSameWithFloat($expected, $combined);
    }

    public function test_cf_user_zero_is_still_valid_calculation(): void
    {
        $result = $this->calc->calculateEvidence(0.0, 1.0);
        $this->assertSameWithFloat(0.0, $result);
    }

    public function test_cf_rule_boundary_minus_one(): void
    {
        $result = $this->calc->calculateEvidence(1.0, -1.0);
        $this->assertSameWithFloat(-1.0, $result);
    }

    public function test_cf_rule_boundary_zero(): void
    {
        $result = $this->calc->calculateEvidence(1.0, 0.0);
        $this->assertSameWithFloat(0.0, $result);
    }

    public function test_cf_rule_boundary_one(): void
    {
        $result = $this->calc->calculateEvidence(1.0, 1.0);
        $this->assertSameWithFloat(1.0, $result);
    }

    public function test_mixed_sign_denominator_zero_returns_zero(): void
    {
        // +1.0 dan -1.0: denominator = 1 - min(1, 1) = 0
        $result = $this->calc->combineMixed(1.0, -1.0);
        $this->assertSameWithFloat(0.0, $result);
    }

    public function test_mixed_sign_denominator_zero_reverse_returns_zero(): void
    {
        // -1.0 dan +1.0: denominator = 1 - min(1, 1) = 0
        $result = $this->calc->combineMixed(-1.0, 1.0);
        $this->assertSameWithFloat(0.0, $result);
    }

    public function test_combine_all_deterministic_order(): void
    {
        $evidences = [0.4, 0.6, 0.8];
        $steps = $this->calc->combineAll($evidences);

        $this->assertCount(3, $steps);
        $this->assertSameWithFloat(0.4, $steps[0]);

        // Langkah 2: 0.4 + 0.6 * (1 - 0.4) = 0.4 + 0.36 = 0.76
        $this->assertSameWithFloat(0.76, $steps[1]);

        // Langkah 3: 0.76 + 0.8 * (1 - 0.76) = 0.76 + 0.192 = 0.952
        $this->assertSameWithFloat(0.952, $steps[2]);
    }

    public function test_combine_all_single_evidence(): void
    {
        $steps = $this->calc->combineAll([0.5]);
        $this->assertSame([0.5], $steps);
    }

    public function test_combine_all_empty(): void
    {
        $steps = $this->calc->combineAll([]);
        $this->assertSame([], $steps);
    }

    public function test_finalize_rounds_only_at_output(): void
    {
        $raw = 0.123456789;
        $result = $this->calc->finalize($raw);
        $this->assertSameWithFloat(0.123457, $result);
    }

    private function assertSameWithFloat(float $expected, float $actual, string $message = ''): void
    {
        $this->assertTrue(abs($expected - $actual) < 1e-9, $message ?: sprintf('Expected %f, got %f', $expected, $actual));
    }
}
