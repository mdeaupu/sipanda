<?php

declare(strict_types=1);

namespace App\Actions\Consultation;

use App\Models\Consultation;
use Illuminate\Support\Str;

readonly class StartConsultationAction
{
    public function execute(array $input = []): Consultation
    {
        $publicId = (string) Str::uuid();
        $rawToken = Str::random(48);
        $tokenHash = hash('sha256', $rawToken);

        $consultation = Consultation::create([
            'public_id' => $publicId,
            'user_id' => null,
            'session_token_hash' => $tokenHash,
            'display_name' => $input['display_name'] ?? null,
            'age' => $input['age'] ?? null,
            'status' => 'draft',
            'knowledge_base_snapshot' => null,
            'consulted_at' => null,
        ]);

        // Simpan token mentah di session untuk verifikasi nanti
        session([
            'consultation_token_' . $publicId => $rawToken,
        ]);

        return $consultation;
    }
}
