<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Actions\KnowledgeBase\CreateDiseaseAction;
use App\Actions\KnowledgeBase\DeactivateDiseaseAction;
use App\Actions\KnowledgeBase\UpdateDiseaseAction;
use App\Livewire\Admin\DiseaseIndex;
use App\Models\Disease;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Artisan;
use Livewire\Livewire;
use Tests\TestCase;

class DiseaseCrudTest extends TestCase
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

    public function test_list_diseases_shows_seeded_data(): void
    {
        $this->actingAs($this->actAsAdmin());

        $response = $this->get(route('admin.diseases.index'));
        $response->assertStatus(200);
        $response->assertSee('Kelola Penyakit');
        $response->assertSee('Selulitis Orbitalis');
        $response->assertSee('P01');
    }

    public function test_create_disease_success(): void
    {
        $this->actingAs($this->actAsAdmin());

        $action = app(CreateDiseaseAction::class);
        $disease = $action->execute([
            'code' => 'P99',
            'name' => 'Penyakit Test',
            'urgency_level' => 'rendu',
            'is_red_flag' => false,
        ]);

        $this->assertDatabaseHas('diseases', [
            'code' => 'P99',
            'name' => 'Penyakit Test',
            'is_active' => true,
        ]);
        $this->assertSame('P99', $disease->code);
    }

    public function test_create_disease_duplicate_code_rejected(): void
    {
        $this->actingAs($this->actAsAdmin());

        $this->expectException(QueryException::class);

        app(CreateDiseaseAction::class)->execute([
            'code' => 'P01', // already exists
            'name' => 'Duplikat',
        ]);
    }

    public function test_update_disease_success(): void
    {
        $this->actingAs($this->actAsAdmin());

        $disease = Disease::where('code', 'P01')->first();
        $action = app(UpdateDiseaseAction::class);

        $updated = $action->execute($disease, [
            'name' => 'Selulitis Orbitalis Diperbarui',
            'urgency_level' => 'tinggi',
            'is_red_flag' => true,
        ]);

        $this->assertSame('Selulitis Orbitalis Diperbarui', $updated->name);
        $this->assertDatabaseHas('diseases', [
            'id' => $disease->id,
            'name' => 'Selulitis Orbitalis Diperbarui',
        ]);
    }

    public function test_deactivate_disease_soft_delete_style(): void
    {
        $this->actingAs($this->actAsAdmin());

        $disease = Disease::where('code', 'P01')->first();
        $action = app(DeactivateDiseaseAction::class);

        $deactivated = $action->execute($disease);

        $this->assertFalse($deactivated->is_active);
        $this->assertDatabaseHas('diseases', [
            'id' => $disease->id,
            'is_active' => false,
        ]);
        // Histori tetap aman: record masih ada, tidak dihapus permanen
        $this->assertNotNull(Disease::find($disease->id));
    }

    public function test_disease_index_renders_via_livewire(): void
    {
        $this->actingAs($this->actAsAdmin());

        Livewire::test(DiseaseIndex::class)
            ->assertSee('Selulitis Orbitalis')
            ->assertSee('Kelola Penyakit');
    }
}
