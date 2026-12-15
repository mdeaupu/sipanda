<?php

declare(strict_types=1);

namespace Tests\Unit\ExpertSystem;

use App\Models\Disease;
use App\Models\LogicRule;
use App\Models\LogicRuleCondition;
use App\Models\Symptom;
use App\Services\ExpertSystem\RuleEvaluator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RuleEvaluatorTest extends TestCase
{
    use RefreshDatabase;
    private RuleEvaluator $evaluator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->evaluator = new RuleEvaluator();
    }

    public function test_diagnosis_rule_match_when_all_antecedents_present(): void
    {
        $disease = Disease::factory()->create(['code' => 'P01', 'name' => 'Test']);
        $s1 = Symptom::factory()->create(['code' => 'G01', 'name' => 'Test 1']);
        $s2 = Symptom::factory()->create(['code' => 'G02', 'name' => 'Test 2']);

        $rule = LogicRule::factory()->for($disease)->create([
            'rule_code' => 'R_TEST',
            'rule_type' => 'diagnosis',
            'cf_rule' => null,
        ]);

        LogicRuleCondition::factory()->for($rule)->for($s1)->create([
            'position' => 1,
            'operator' => 'AND',
        ]);
        LogicRuleCondition::factory()->for($rule)->for($s2)->create([
            'position' => 2,
            'operator' => 'AND',
        ]);

        $trace = $this->evaluator->evaluate([$s1->id, $s2->id]);

        $this->assertCount(1, $trace);
        $this->assertTrue($trace[0]['matched']);
        $this->assertSame('R_TEST', $trace[0]['rule_code']);
        $this->assertSame('diagnosis', $trace[0]['rule_type']);
    }

    public function test_diagnosis_rule_no_match_when_antecedent_missing(): void
    {
        $disease = Disease::factory()->create(['code' => 'P01', 'name' => 'Test']);
        $s1 = Symptom::factory()->create(['code' => 'G01', 'name' => 'Test 1']);
        $s2 = Symptom::factory()->create(['code' => 'G02', 'name' => 'Test 2']);

        $rule = LogicRule::factory()->for($disease)->create([
            'rule_code' => 'R_TEST2',
            'rule_type' => 'diagnosis',
            'cf_rule' => null,
        ]);

        LogicRuleCondition::factory()->for($rule)->for($s1)->create([
            'position' => 1,
            'operator' => 'AND',
        ]);
        LogicRuleCondition::factory()->for($rule)->for($s2)->create([
            'position' => 2,
            'operator' => 'AND',
        ]);

        $trace = $this->evaluator->evaluate([$s1->id]);

        $this->assertCount(1, $trace);
        $this->assertFalse($trace[0]['matched']);
    }

    public function test_rejection_rule_is_evaluated(): void
    {
        $disease = Disease::factory()->create(['code' => 'P01', 'name' => 'Test']);
        $s1 = Symptom::factory()->create(['code' => 'G10', 'name' => 'Test rejection']);

        $rule = LogicRule::factory()->for($disease)->create([
            'rule_code' => 'R_REJ',
            'rule_type' => 'rejection',
            'consequent_is_negated' => true,
            'cf_rule' => -1.0,
        ]);

        LogicRuleCondition::factory()->for($rule)->for($s1)->create([
            'position' => 1,
            'operator' => 'AND',
        ]);

        $trace = $this->evaluator->evaluate([$s1->id]);

        $this->assertCount(1, $trace);
        $this->assertTrue($trace[0]['matched']);
        $this->assertSame('rejection', $trace[0]['rule_type']);
        $this->assertTrue($trace[0]['trace']['consequent_is_negated']);
    }

    public function test_empty_input_returns_empty_trace(): void
    {
        $trace = $this->evaluator->evaluate([]);
        $this->assertSame([], $trace);
    }
}
