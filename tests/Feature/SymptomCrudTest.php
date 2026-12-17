<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Actions\KnowledgeBase\CreateSymptomAction;
use App\Actions\KnowledgeBase\DeactivateSymptomAction;
use App\Actions\KnowledgeBase\UpdateSymptomAction;
use App\Livewire\Admin\SymptomIndex;
use App\Models\Symptom;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Artisan;
use Livewire\Livewire;
use Tests\TestCase;

class SymptomCrudTest extends TestCase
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

    public function test_list_symptoms_shows_seeded_data(): void
    {
        $this->actingAs($this->actAsAdmin());

        $response = $this->get(route('admin.symptoms.index'));
        $response->assertStatus(200);
        $response->assertSee('Mata nyeri hebat');
        $response->assertSee('G01');
    }

    public function test_create_symptom_success(): void
    {
        $this->actingAs($this->actAsAdmin());

        $action = app(CreateSymptomAction::class);
        $symptom = $action->execute([
            'code' => 'G99',
            'name' => 'Gejala Test',
            'question' => 'Apakah ini gejala test?',
            'is_red_flag' => false,
        ]);

        $this->assertDatabaseHas('symptoms', [
            'code' => 'G99',
            'name' => 'Gejala Test',
            'is_active' => true,
        ]);
        $this->assertSame('G99', $symptom->code);
    }

    public function test_create_symptom_duplicate_code_rejected(): void
    {
        $this->actingAs($this->actAsAdmin());

        $this->expectException(QueryException::class);

        app(CreateSymptomAction::class)->execute([
            'code' => 'G01', // already exists
            'name' => 'Duplikat',
            'question' => 'Test?',
        ]);
    }

    public function test_update_symptom_success(): void
    {
        $this->actingAs($this->actAsAdmin());

        $symptom = Symptom::where('code', 'G01')->first();
        $action = app(UpdateSymptomAction::class);

        $updated = $action->execute($symptom, [
            'name' => 'Mata Nyeri Hebat Diperbarui',
            'question' => 'Pertanyaan baru?',
        ]);

        $this->assertSame('Mata Nyeri Hebat Diperbarui', $updated->name);
        $this->assertDatabaseHas('symptoms', [
            'id' => $symptom->id,
            'name' => 'Mata Nyeri Hebat Diperbarui',
        ]);
    }

    public function test_deactivate_symptom_soft_delete_style(): void
    {
        $this->actingAs($this->actAsAdmin());

        $symptom = Symptom::where('code', 'G01')->first();
        $action = app(DeactivateSymptomAction::class);

        $deactivated = $action->execute($symptom);

        $this->assertFalse($deactivated->is_active);
        $this->assertDatabaseHas('symptoms', [
            'id' => $symptom->id,
            'is_active' => false,
        ]);
        $this->assertNotNull(Symptom::find($symptom->id));
    }

    public function test_symptom_index_renders_via_livewire(): void
    {
        $this->actingAs($this->actAsAdmin());

        Livewire::test(SymptomIndex::class)
            ->assertSee('Mata nyeri hebat')
            ->assertSee('Kelola Gejala');
    }
}
