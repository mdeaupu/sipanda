<?php

declare(strict_types=1);

namespace Tests\Unit\ExpertSystem;

use App\Models\Disease;
use App\Models\DiseaseSymptomRule;
use App\Models\Symptom;
use App\Services\ExpertSystem\CertaintyFactorCalculator;
use App\Services\ExpertSystem\DiagnosisEngine;
use App\Services\ExpertSystem\EvidenceProcessor;
use App\Services\ExpertSystem\RuleEvaluator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DiagnosisEngineTest extends TestCase
{
    use RefreshDatabase;
    private DiagnosisEngine $engine;

    protected function setUp(): void
    {
        parent::setUp();
        $this->engine = new DiagnosisEngine(
            new EvidenceProcessor(),
            new RuleEvaluator(),
            new CertaintyFactorCalculator()
        );
    }

    public function test_no_relevant_evidence_returns_empty_results(): void
    {
        $result = $this->engine->run([]);
        $this->assertSame([], $result['results']);
        $this->assertSame([], $result['logic_trace']);
    }

    public function test_single_evidence_for_one_disease(): void
    {
        $disease = Disease::factory()->create(['code' => 'P01', 'name' => 'Test Disease', 'is_red_flag' => false]);
        $symptom = Symptom::factory()->create(['code' => 'G01', 'name' => 'Test Symptom']);

        DiseaseSymptomRule::factory()->create([
            'disease_id' => $disease->id,
            'symptom_id' => $symptom->id,
            'cf_rule' => 1.0,
        ]);

        $result = $this->engine->run([
            ['symptom_id' => $symptom->id, 'cf_user' => 0.8],
        ]);

        $this->assertCount(1, $result['results']);
        $this->assertSameWithFloat(0.8, $result['results'][0]['final_cf']);
        $this->assertSame('P01', $result['results'][0]['disease']->code);
        $this->assertCount(1, $result['results'][0]['evidence']);
    }

    public function test_duplicate_symptom_for_same_disease_is_not_double_counted(): void
    {
        $disease = Disease::factory()->create(['code' => 'P01', 'name' => 'Test Disease']);
        $symptom = Symptom::factory()->create(['code' => 'G01', 'name' => 'Test Symptom']);

        DiseaseSymptomRule::factory()->create([
            'disease_id' => $disease->id,
            'symptom_id' => $symptom->id,
            'cf_rule' => 1.0,
        ]);

        // Sama gejala dikirim dua kali
        $result = $this->engine->run([
            ['symptom_id' => $symptom->id, 'cf_user' => 0.8],
            ['symptom_id' => $symptom->id, 'cf_user' => 0.8],
        ]);

        $this->assertCount(1, $result['results']);
        $this->assertCount(1, $result['results'][0]['evidence']);
        $this->assertSameWithFloat(0.8, $result['results'][0]['final_cf']);
    }

    public function test_multiple_evidence_combines_deterministically(): void
    {
        $disease = Disease::factory()->create(['code' => 'P01', 'name' => 'Test Disease']);
        $s1 = Symptom::factory()->create(['code' => 'G01', 'name' => 'Symptom 1']);
        $s2 = Symptom::factory()->create(['code' => 'G02', 'name' => 'Symptom 2']);

        DiseaseSymptomRule::factory()->create([
            'disease_id' => $disease->id,
            'symptom_id' => $s1->id,
            'cf_rule' => 1.0,
        ]);
        DiseaseSymptomRule::factory()->create([
            'disease_id' => $disease->id,
            'symptom_id' => $s2->id,
            'cf_rule' => 1.0,
        ]);

        // Kirim dalam urutan terbalik (G02 dulu, G01 kedua) - harus tetap diurutkan G01 dulu
        $result = $this->engine->run([
            ['symptom_id' => $s2->id, 'cf_user' => 0.6],
            ['symptom_id' => $s1->id, 'cf_user' => 0.8],
        ]);

        $this->assertCount(1, $result['results']);
        $evidence = $result['results'][0]['evidence'];
        $this->assertCount(2, $evidence);
        $this->assertSame('G01', $evidence[0]->symptomCode);
        $this->assertSame('G02', $evidence[1]->symptomCode);
    }

    public function test_opposing_evidence_from_rejection_rule(): void
    {
        $disease = Disease::factory()->create(['code' => 'P03', 'name' => 'Katarak']);
        $symptom = Symptom::factory()->create(['code' => 'G01', 'name' => 'Mata nyeri hebat']);

        // G01 -> P03 dengan CF -0.8 (rejection)
        DiseaseSymptomRule::factory()->create([
            'disease_id' => $disease->id,
            'symptom_id' => $symptom->id,
            'cf_rule' => -0.8,
        ]);

        $result = $this->engine->run([
            ['symptom_id' => $symptom->id, 'cf_user' => 1.0],
        ]);

        $this->assertCount(1, $result['results']);
        $this->assertSameWithFloat(-0.8, $result['results'][0]['final_cf']);
        $this->assertSame('opposing', $result['results'][0]['evidence'][0]->evidenceType);
    }

    private function assertSameWithFloat(float $expected, float $actual, string $message = ''): void
    {
        $this->assertTrue(abs($expected - $actual) < 1e-9, $message ?: sprintf('Expected %f, got %f', $expected, $actual));
    }
}
