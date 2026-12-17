<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Actions\KnowledgeBase\CreateDiseaseSymptomRuleAction;
use App\Livewire\Admin\CfRuleIndex;
use App\Models\Disease;
use App\Models\DiseaseSymptomRule;
use App\Models\Symptom;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Artisan;
use Livewire\Livewire;
use Tests\TestCase;

class CfRuleValidationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Artisan::call('migrate:fresh');
        Artisan::call('db:seed');
    }

    protected function actAsAdmin(): User
    {
        return User::where('email', 'admin@sipanda.local')->first();
    }

    public function test_cf_rule_range_validation_rejects_below_minus_one(): void
    {
        $this->actingAs($this->actAsAdmin());

        $this->expectException(\InvalidArgumentException::class);

        app(CreateDiseaseSymptomRuleAction::class)->execute([
            'disease_id' => Disease::where('code', 'P01')->first()->id,
            'symptom_id' => Symptom::where('code', 'G01')->first()->id,
            'cf_rule' => -1.5,
        ]);
    }

    public function test_cf_rule_range_validation_rejects_above_one(): void
    {
        $this->actingAs($this->actAsAdmin());

        $this->expectException(\InvalidArgumentException::class);

        app(CreateDiseaseSymptomRuleAction::class)->execute([
            'disease_id' => Disease::where('code', 'P01')->first()->id,
            'symptom_id' => Symptom::where('code', 'G01')->first()->id,
            'cf_rule' => 1.5,
        ]);
    }

    public function test_cf_rule_accepts_boundary_values(): void
    {
        $this->actingAs($this->actAsAdmin());

        $disease = Disease::where('code', 'P01')->first();

        // G03, G04, G06 tidak memiliki rule untuk P01 di seeder
        $sG03 = Symptom::where('code', 'G03')->first();
        $sG04 = Symptom::where('code', 'G04')->first();
        $sG06 = Symptom::where('code', 'G06')->first();

        // CF = -1.0 should be accepted
        $rule = app(CreateDiseaseSymptomRuleAction::class)->execute([
            'disease_id' => $disease->id,
            'symptom_id' => $sG03->id,
            'cf_rule' => -1.0,
        ]);
        $this->assertSame(-1.0, (float) $rule->cf_rule);

        // CF = 0.0 should be accepted
        $rule2 = app(CreateDiseaseSymptomRuleAction::class)->execute([
            'disease_id' => $disease->id,
            'symptom_id' => $sG04->id,
            'cf_rule' => 0.0,
        ]);
        $this->assertSame(0.0, (float) $rule2->cf_rule);

        // CF = 1.0 should be accepted
        $rule3 = app(CreateDiseaseSymptomRuleAction::class)->execute([
            'disease_id' => $disease->id,
            'symptom_id' => $sG06->id,
            'cf_rule' => 1.0,
        ]);
        $this->assertSame(1.0, (float) $rule3->cf_rule);
    }

    public function test_duplicate_relation_rejected(): void
    {
        $this->actingAs($this->actAsAdmin());

        $disease = Disease::where('code', 'P01')->first();
        $symptom = Symptom::where('code', 'G01')->first();

        // Pasangan sudah ada dari seeder
        $existing = DiseaseSymptomRule::where('disease_id', $disease->id)
            ->where('symptom_id', $symptom->id)
            ->first();

        $this->assertNotNull($existing, 'Pasangan P01-G01 harus sudah ada dari seeder');

        // Mencoba membuat duplikat harus gagal karena unique constraint
        $this->expectException(QueryException::class);

        app(CreateDiseaseSymptomRuleAction::class)->execute([
            'disease_id' => $disease->id,
            'symptom_id' => $symptom->id,
            'cf_rule' => 0.5,
        ]);
    }

    public function test_cf_rule_index_renders_via_livewire(): void
    {
        $this->actingAs($this->actAsAdmin());

        Livewire::test(CfRuleIndex::class)
            ->assertSee('Kelola Aturan CF');
    }
}
