<?php

declare(strict_types=1);

namespace Tests\Unit\ExpertSystem;

use App\Models\Disease;
use App\Models\DiseaseSymptomRule;
use App\Models\Symptom;
use App\DTO\ExpertSystem\EvidenceDto;
use App\DTO\ExpertSystem\DiagnosisResultDto;
use App\Services\ExpertSystem\DiagnosisResultBuilder;
use App\Services\ExpertSystem\KnowledgeBaseValidator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Tests\TestCase;

class KnowledgeBaseValidatorTest extends TestCase
{
    use RefreshDatabase;
    private KnowledgeBaseValidator $validator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->validator = new KnowledgeBaseValidator();
    }

    public function test_valid_knowledge_base_passes_validation(): void
    {
        $this->assertTrue($this->validator->isValid());
        $this->assertSame([], $this->validator->validateAll());
    }

    public function test_cf_rule_out_of_range_is_flagged(): void
    {
        $disease = Disease::factory()->create(['code' => 'P01', 'name' => 'Test']);
        $symptom = Symptom::factory()->create(['code' => 'G01', 'name' => 'Test']);

        DiseaseSymptomRule::factory()->create([
            'disease_id' => $disease->id,
            'symptom_id' => $symptom->id,
            'cf_rule' => 1.5,
        ]);

        $errors = $this->validator->validateCfRuleRange();
        $this->assertNotEmpty($errors);
        $this->assertStringContainsString('di luar rentang', $errors[0]);
    }

    public function test_cf_rule_at_boundary_is_valid(): void
    {
        $disease = Disease::factory()->create(['code' => 'P01', 'name' => 'Test']);
        $symptom = Symptom::factory()->create(['code' => 'G01', 'name' => 'Test']);

        DiseaseSymptomRule::factory()->create([
            'disease_id' => $disease->id,
            'symptom_id' => $symptom->id,
            'cf_rule' => 1.0,
        ]);

        $errors = $this->validator->validateCfRuleRange();
        $this->assertSame([], $errors);
    }

    public function test_duplicate_disease_symptom_pair_is_flagged(): void
    {
        $disease = Disease::factory()->create(['code' => 'P02', 'name' => 'Test']);
        $symptom = Symptom::factory()->create(['code' => 'G02', 'name' => 'Test']);

        Schema::table('disease_symptom_rules', function (Blueprint $table) {
            $table->dropUnique('disease_symptom_rules_disease_id_symptom_id_unique');
        });

        DiseaseSymptomRule::factory()->create([
            'disease_id' => $disease->id,
            'symptom_id' => $symptom->id,
            'cf_rule' => 0.5,
        ]);
        DiseaseSymptomRule::factory()->create([
            'disease_id' => $disease->id,
            'symptom_id' => $symptom->id,
            'cf_rule' => 0.8,
        ]);

        $errors = $this->validator->validateNoDuplicatePairs();
        $this->assertNotEmpty($errors);
        $this->assertStringContainsString('duplikasi', $errors[0]);
    }

    public function test_result_builder_ranks_by_final_cf_desc(): void
    {
        $builder = new DiagnosisResultBuilder();

        $d1 = Disease::factory()->create(['code' => 'P01', 'name' => 'Disease 1', 'is_red_flag' => false]);
        $d2 = Disease::factory()->create(['code' => 'P02', 'name' => 'Disease 2', 'is_red_flag' => false]);

        $results = [
            [
                'disease' => $d2,
                'final_cf' => 0.9,
                'evidence' => [],
                'combine_steps' => [0.9],
            ],
            [
                'disease' => $d1,
                'final_cf' => 0.7,
                'evidence' => [],
                'combine_steps' => [0.7],
            ],
        ];

        $dtos = $builder->build($results, []);

        $this->assertCount(2, $dtos);
        $this->assertSame(1, $dtos[0]->ranking);
        $this->assertSame('P02', $dtos[0]->diseaseCode);
        $this->assertSame(2, $dtos[1]->ranking);
        $this->assertSame('P01', $dtos[1]->diseaseCode);
    }

    public function test_result_builder_tie_breaker_by_disease_code_asc(): void
    {
        $builder = new DiagnosisResultBuilder();

        $d1 = Disease::factory()->create(['code' => 'P01', 'name' => 'Disease 1', 'is_red_flag' => false]);
        $d2 = Disease::factory()->create(['code' => 'P02', 'name' => 'Disease 2', 'is_red_flag' => false]);

        $results = [
            [
                'disease' => $d2,
                'final_cf' => 0.5,
                'evidence' => [],
                'combine_steps' => [0.5],
            ],
            [
                'disease' => $d1,
                'final_cf' => 0.5,
                'evidence' => [],
                'combine_steps' => [0.5],
            ],
        ];

        $dtos = $builder->build($results, []);

        $this->assertSame('P01', $dtos[0]->diseaseCode);
        $this->assertSame('P02', $dtos[1]->diseaseCode);
    }

    public function test_red_flag_warning_independent_of_ranking(): void
    {
        $builder = new DiagnosisResultBuilder();

        $d1 = Disease::factory()->create(['code' => 'P01', 'name' => 'Selulitis Orbitalis', 'is_red_flag' => true]);
        $d2 = Disease::factory()->create(['code' => 'P09', 'name' => 'Miopia', 'is_red_flag' => false]);

        // P01 dengan CF lebih rendah dari P09, tapi masih dapat warning
        $results = [
            [
                'disease' => $d2,
                'final_cf' => 0.9,
                'evidence' => [
                    (new \App\DTO\ExpertSystem\EvidenceDto(
                        symptomCode: 'G01',
                        symptomName: 'Test',
                        cfUser: 1.0,
                        cfRule: 0.9,
                        cfEvidence: 0.9,
                        evidenceType: 'supporting',
                        combinePosition: 1,
                    )),
                ],
                'combine_steps' => [0.9],
            ],
            [
                'disease' => $d1,
                'final_cf' => 0.4,
                'evidence' => [
                    (new \App\DTO\ExpertSystem\EvidenceDto(
                        symptomCode: 'G01',
                        symptomName: 'Test',
                        cfUser: 1.0,
                        cfRule: 0.4,
                        cfEvidence: 0.4,
                        evidenceType: 'supporting',
                        combinePosition: 1,
                    )),
                ],
                'combine_steps' => [0.4],
            ],
        ];

        $dtos = $builder->build($results, []);

        $this->assertTrue($dtos[1]->isRedFlag);
        $this->assertNotNull($dtos[1]->redFlagWarning);
        $this->assertStringContainsString('Peringatan medis', $dtos[1]->redFlagWarning);
        $this->assertFalse($dtos[0]->isRedFlag);
        $this->assertNull($dtos[0]->redFlagWarning);
    }

    public function test_result_builder_separates_supporting_and_opposing(): void
    {
        $builder = new DiagnosisResultBuilder();

        $d1 = Disease::factory()->create(['code' => 'P01', 'name' => 'Test', 'is_red_flag' => false]);

        $results = [
            [
                'disease' => $d1,
                'final_cf' => 0.5,
                'evidence' => [
                    (new \App\DTO\ExpertSystem\EvidenceDto(
                        symptomCode: 'G01',
                        symptomName: 'Test',
                        cfUser: 1.0,
                        cfRule: 0.5,
                        cfEvidence: 0.5,
                        evidenceType: 'supporting',
                        combinePosition: 1,
                    )),
                    (new \App\DTO\ExpertSystem\EvidenceDto(
                        symptomCode: 'G02',
                        symptomName: 'Test 2',
                        cfUser: 1.0,
                        cfRule: -0.5,
                        cfEvidence: -0.5,
                        evidenceType: 'opposing',
                        combinePosition: 2,
                    )),
                ],
                'combine_steps' => [0.5, 0.0],
            ],
        ];

        $dtos = $builder->build($results, []);

        $this->assertCount(1, $dtos);
        $supporting = array_filter($dtos[0]->evidenceTrace, fn ($e) => $e->evidenceType === 'supporting');
        $opposing = array_filter($dtos[0]->evidenceTrace, fn ($e) => $e->evidenceType === 'opposing');
        $this->assertCount(1, $supporting);
        $this->assertCount(1, $opposing);
    }
}
