# SIPANDA — Implementation Plan (4 Fase)

**Project:** SIPANDA — Sistem Pakar Identifikasi Penyakit pada Mata  
**Lokasi plan:** `.kilo/plans/1797344395242-sipanda-implementation-plan.md`  
**Status:** Siap diimplementasi (Plan Mode, belum ada kode yang ditulis)

---

## 1. Dokumentasi yang Perlu Diperbarui (Sebelum Kode)

### 1.1 `docs/BUSINESS_RULES.md` — Bagian 10 (Terkunci)

Ganti seluruh isi Bagian 10 dengan:

```markdown
## 10. Decisions to Lock (TERKUNCI)

### 10.1 Skala CF User
| Jawaban | CF User | Tindakan |
|---|---:|---|
| Tidak tahu | 0.0 | Diabaikan sebagai non-evidence (tidak masuk perhitungan) |
| Mungkin | 0.4 | Evidence positif |
| Kemungkinan besar | 0.6 | Evidence positif |
| Hampir pasti | 0.8 | Evidence positif |
| Pasti | 1.0 | Evidence positif |

Gejala yang tidak dipilih pengguna tidak otomatis diberi CF User negatif (BR-IN-05).

### 10.2 Aturan AND (31 Rule) vs `disease_symptom_rules`
- Semua penyakit yang memiliki minimal 1 evidence relevan dihitung skor CF-nya dari `disease_symptom_rules`.
- Evaluasi 31 aturan AND hanya dicatat sebagai `logic_trace` (matched / non-matched) per aturan.
- Aturan AND **tidak memfilter** atau menghapus kandidat dengan evidence parsial (BR-LOGIC-06).
- `logic_trace` dan `evidence_trace` disimpan terpisah dan dapat dibedakan.

### 10.3 Aturan Penolakan (9 Rule)
- Dicatat di `logic_trace` dan menyumbang `opposing` evidence ke `CertaintyFactorCalculator`.
- **Deduplikasi wajib berdasarkan `(disease_id, symptom_id)`** agar pasangan yang sudah ada di `disease_symptom_rules` (contoh: `G01 → ¬P03` dengan CF -0.8) tidak dihitung ganda.
- CF -1.0 dan -0.8 = rejection rules eksplisit (negative evidence).
- CF -0.4 dan -0.6 = negative evidence CF biasa, dihitung melalui rumus standar, bukan hard rejection.

### 10.4 Fallback Penyebut Nol & Urutan Evidence
- Rumus beda tanda: jika `!is_finite($denominator) || abs($denominator) < 1e-9`, kembalikan `0.0`.
- Hasil non-finite (NaN/Infinity) pada setiap langkah combine → `0.0`.
- Pembulatan hanya pada output akhir (BR-CF-07).
- Urutan evidence: `symptom.code ASC`, lalu `id ASC` sebagai kunci sekunder.
- Urutan aktual disimpan di `diagnosis_evidences.combine_position` untuk audit deterministik.

### 10.5 Pemicu Red-Flag Darurat
- Ditandai eksplisit pada master penyakit dan gejala untuk **P01 (Selulitis Orbitalis)**, **P07 (Ablasio Retina)**, dan **P10 (Oftalmia Neonatorum)**.
- Peringatan medis tampil **indipenden dari peringkat CF tertinggi**.
- Kolom `urgency_level` dan `is_red_flag` pada tabel `diseases` dan `symptoms`.
```

### 1.2 `docs/DATABASE_SCHEMA.md` — Tambahkan Kolom Red-Flag

Pada tabel `diseases`, tambahkan:

| Column | Type | Constraint |
|---|---|---|
| `urgency_level` | VARCHAR(20) | nullable, controlled values (rendu, sedang, tinggi) |
| `is_red_flag` | BOOLEAN | default false |

Pada tabel `symptoms`, tambahkan:

| Column | Type | Constraint |
|---|---|---|
| `is_red_flag` | BOOLEAN | default false |

---

## 2. Implementation Plan — 4 Fase

### Fase 1: Foundation — Migrations, Models, Seeder

**Tujuan:** Membangun fondasi data knowledge base dari `docs/rulebase.md` yang sudah rapi.

**File yang akan dibuat:**

| File | Keterangan |
|---|---|
| `database/migrations/xxxx_xx_xx_xxxxxx_create_diseases_table.php` | Tabel `diseases` + `urgency_level`, `is_red_flag`, soft delete |
| `database/migrations/xxxx_xx_xx_xxxxxx_create_symptoms_table.php` | Tabel `symptoms` + `is_red_flag`, soft delete |
| `database/migrations/xxxx_xx_xx_xxxxxx_create_disease_symptom_rules_table.php` | Tabel `disease_symptom_rules` DECIMAL(4,3), unique pair |
| `database/migrations/xxxx_xx_xx_xxxxxx_create_logic_rules_table.php` | Tabel `logic_rules` (diagnosis/rejection), CF nullable |
| `database/migrations/xxxx_xx_xx_xxxxxx_create_logic_rule_conditions_table.php` | Tabel `logic_rule_conditions` (antecedent, position) |
| `database/migrations/xxxx_xx_xx_xxxxxx_create_consultations_table.php` | Tabel `consultations` + `public_id` UUID, `session_token_hash`, snapshot JSON |
| `database/migrations/xxxx_xx_xx_xxxxxx_create_consultation_symptoms_table.php` | Tabel `consultation_symptoms` + user_cf, snapshot |
| `database/migrations/xxxx_xx_xx_xxxxxx_create_diagnosis_results_table.php` | Tabel `diagnosis_results` + final_cf DECIMAL(8,6), ranking |
| `database/migrations/xxxx_xx_xx_xxxxxx_create_diagnosis_evidences_table.php` | Tabel `diagnosis_evidences` + combine_position, evidence_type |
| `database/migrations/xxxx_xx_xx_xxxxxx_create_consultation_logic_rules_table.php` | Tabel `consultation_logic_rules` (trace snapshot JSON) |
| `app/Models/Disease.php` | Eloquent model, relasi ke symptoms via disease_symptom_rules |
| `app/Models/Symptom.php` | Eloquent model |
| `app/Models/DiseaseSymptomRule.php` | Eloquent model, CF rule value |
| `app/Models/LogicRule.php` | Eloquent model, rule_type diagnosis/rejection |
| `app/Models/LogicRuleCondition.php` | Eloquent model, antecedent position |
| `app/Models/Consultation.php` | Eloquent model, public_id, session_token_hash |
| `app/Models/ConsultationSymptom.php` | Eloquent model |
| `app/Models/DiagnosisResult.php` | Eloquent model |
| `app/Models/DiagnosisEvidence.php` | Eloquent model |
| `app/Models/ConsultationLogicRule.php` | Eloquent model |
| `database/seeders/KnowledgeBaseSeeder.php` | Seeder idempoten dari `docs/rulebase.md` (10 penyakit, 41 gejala, 53 pasangan CF, 31 rule AND, 9 rule penolakan) |

**File yang akan diubah:**

| File | Perubahan |
|---|---|
| `database/migrations/0001_01_01_000000_create_users_table.php` | Tambahkan `role`, `is_active` pada users (jika belum ada) |

**Aturan penting:**
- Semua kolom CF menggunakan `DECIMAL`, bukan `FLOAT` (DATABASE_SCHEMA.md).
- Tanpa `onDelete('cascade')` pada tabel histori (consultations, diagnosis_results, diagnosis_evidences, consultation_logic_rules).
- Unique constraint: `(disease_id, symptom_id)` pada disease_symptom_rules; `(consultation_id, symptom_id)` pada consultation_symptoms; `(consultation_id, disease_id)` pada diagnosis_results.
- Seeder harus idempoten (gunakan `updateOrCreate` / `firstOrCreate`).
- 53 pasangan CF Rule unik (duplikasi G01→P03 dan G04→P04 sudah dirapikan di rulebase.md).

**Verifikasi Fase 1:**
```
./vendor/bin/pest --filter=KnowledgeBaseSeeder
php artisan migrate:fresh --seed
php artisan tinker --execute="echo \App\Models\Disease::count(); echo \App\Models\Symptom::count();"
```

---

### Fase 2: Pure Domain Services + Unit Test

**Tujuan:** Mesin CF dan inferensi yang dapat diuji tanpa browser/Livewire.

**File yang akan dibuat:**

| File | Keterangan |
|---|---|
| `app/DTO/ExpertSystem/EvidenceDto.php` | DTO: symptom_code, cf_user, cf_rule, cf_evidence, evidence_type |
| `app/DTO/ExpertSystem/DiagnosisResultDto.php` | DTO: disease_code, disease_name, final_cf, ranking, evidence_trace, logic_trace |
| `app/Services/ExpertSystem/EvidenceProcessor.php` | Validasi dan normalisasi evidence dari consultation_symptoms |
| `app/Services/ExpertSystem/RuleEvaluator.php` | Evaluasi 31 aturan AND + 9 aturan penolakan, hasil logic_trace |
| `app/Services/ExpertSystem/CertaintyFactorCalculator.php` | CF_evidence, CF combine (positif-positif, negatif-negatif, beda tanda, fallback penyebut nol) |
| `app/Services/ExpertSystem/DiagnosisEngine.php` | Orkestrasi kalkulasi seluruh hipotesis, deduplikasi opposing evidence |
| `app/Services/ExpertSystem/DiagnosisResultBuilder.php` | Ranking, trace, penjelasan, red-flag warning |
| `app/Services/ExpertSystem/KnowledgeBaseValidator.php` | Validasi kode unik, rentang CF [-1,1], duplicate relation |
| `tests/Unit/ExpertSystem/CertaintyFactorCalculatorTest.php` | Unit test: single evidence, pos+pos, neg+neg, pos+neg, CF User zero, boundary (-1,0,1), mixed-sign denominator zero, deterministic order, no evidence, rejection rule |
| `tests/Unit/ExpertSystem/RuleEvaluatorTest.php` | Unit test: 31 aturan AND match/non-match, 9 aturan penolakan |
| `tests/Unit/ExpertSystem/DiagnosisEngineTest.php` | Unit test: orchestrasi akhir, ranking, trace |
| `tests/Unit/ExpertSystem/KnowledgeBaseValidatorTest.php` | Unit test: validasi CF range, duplicate relation |

**Rumus CF (CertaintyFactorCalculator):**
- `CF_evidence = CF_User × CF_Rule`
- Positif + positif: `CF1 + CF2 × (1 − CF1)`
- Negatif + negatif: `CF1 + CF2 × (1 + CF1)`
- Beda tanda: `(CF1 + CF2) / (1 − min(|CF1|, |CF2|))`, fallback `0.0` jika penyebut nol/non-finite
- Satu evidence: hasil sama dengan evidence
- Urutan: `symptom.code ASC`, `id ASC`
- Pembulatan hanya pada output

**Verifikasi Fase 2:**
```
./vendor/bin/pest tests/Unit/ExpertSystem/
```

---

### Fase 3: Public Consultation Flow

**Tujuan:** Konsultasi anonim dengan UUID, transaksi DB penuh, snapshot rule, UI Livewire + Mary UI.

**File yang akan dibuat:**

| File | Keterangan |
|---|---|
| `app/Actions/Consultation/StartConsultationAction.php` | Buat konsultasi anonim, generate public_id + session_token_hash |
| `app/Actions/Consultation/SubmitConsultationAction.php` | Validasi input, hitung diagnosis, simpan snapshot + hasil dalam satu transaksi |
| `app/Livewire/Public/ConsultationForm.php` | Livewire component: pemilihan gejala + CF User |
| `app/Livewire/Public/ConsultationResult.php` | Livewire component: hasil ranking, evidence trace, red-flag warning |
| `resources/views/livewire/public/consultation-form.blade.php` | Blade view form konsultasi |
| `resources/views/livewire/public/consultation-result.blade.php` | Blade view hasil konsultasi |
| `resources/views/pages/users/index.blade.php` | Halaman utama (landing + disclaimer) |
| `routes/web.php` | Tambahkan route konsultasi dan hasil |
| `resources/css/app.css` | Tidak berubah (sudah sesuai DESIGN_SYSTEM.md) |

**Aturan penting:**
- Konsultasi anonim tanpa registrasi wajib (BR-IN-01).
- `public_id` berupa UUID/CHAR(36), bukan ID berurutan (BR-HIST-06).
- `session_token_hash` untuk melindungi sesi anonim.
- Snapshot CF Rule disimpan pada setiap konsultasi (BR-HIST-03).
- Semua simpan dalam satu transaksi DB (ARCHITECTURE.md Section 6).
- Red-flag warning untuk P01, P07, P10 muncul indipenden dari peringkat CF (BUSINESS_RULES.md Section 10.5).
- Disclaimer sebelum dan sesudah konsultasi (PRD.md Section 11).

**Verifikasi Fase 3:**
```
./vendor/bin/pest tests/Feature/ConsultationTest.php
```

---

### Fase 4: Admin Auth + CRUD Knowledge Base + Riwayat + Feature Test

**Tujuan:** Area admin terlindungi, CRUD knowledge base dengan soft delete, riwayat konsultasi berbasis snapshot.

**File yang akan dibuat:**

| File | Keterangan |
|---|---|
| `app/Actions/KnowledgeBase/CreateDiseaseAction.php` | CRUD create disease |
| `app/Actions/KnowledgeBase/UpdateDiseaseAction.php` | CRUD update disease |
| `app/Actions/KnowledgeBase/DeactivateDiseaseAction.php` | Soft delete/deactivation disease |
| `app/Actions/KnowledgeBase/CreateSymptomAction.php` | CRUD create symptom |
| `app/Actions/KnowledgeBase/UpdateSymptomAction.php` | CRUD update symptom |
| `app/Actions/KnowledgeBase/DeactivateSymptomAction.php` | Soft delete/deactivation symptom |
| `app/Actions/KnowledgeBase/CreateDiseaseSymptomRuleAction.php` | CRUD CF rule, validasi range [-1,1] |
| `app/Actions/KnowledgeBase/UpdateDiseaseSymptomRuleAction.php` | CRUD update CF rule |
| `app/Actions/KnowledgeBase/DeactivateDiseaseSymptomRuleAction.php` | Deactivation CF rule |
| `app/Livewire/Admin/DiseaseIndex.php` | Livewire: daftar penyakit |
| `app/Livewire/Admin/DiseaseForm.php` | Livewire: form tambah/edit penyakit |
| `app/Livewire/Admin/SymptomIndex.php` | Livewire: daftar gejala |
| `app/Livewire/Admin/SymptomForm.php` | Livewire: form tambah/edit gejala |
| `app/Livewire/Admin/CfRuleIndex.php` | Livewire: daftar CF rule |
| `app/Livewire/Admin/CfRuleForm.php` | Livewire: form tambah/edit CF rule |
| `app/Livewire/Admin/ConsultationHistoryIndex.php` | Livewire: riwayat konsultasi |
| `app/Livewire/Admin/ConsultationHistoryDetail.php` | Livewire: detail konsultasi + snapshot |
| `resources/views/livewire/admin/*.blade.php` | Blade views admin |
| `tests/Feature/AdminAuthTest.php` | Feature: unauthenticated admin denied |
| `tests/Feature/DiseaseCrudTest.php` | Feature: CRUD penyakit |
| `tests/Feature/SymptomCrudTest.php` | Feature: CRUD gejala |
| `tests/Feature/CfRuleValidationTest.php` | Feature: CF range validation, duplicate relation rejected |
| `tests/Feature/ConsultationFlowTest.php` | Feature: anonymous consultation completes, snapshot persists, result trace matches evidence |
| `tests/Feature/HistoricalResultTest.php` | Feature: historical result unchanged after rule update |
| `tests/Feature/MedicalWarningTest.php` | Feature: medical warning appears for red-flag triggers |

**Aturan penting:**
- Admin route wajib autentikasi dan authorization (AGENTS.md Section 10).
- Validasi server-side pada semua input CRUD.
- Soft delete/deactivation untuk data yang direferensikan (BR-KB-06).
- Perubahan rulebase berlaku untuk konsultasi baru, tidak mengubah histori (BR-HIST-05).
- CF range validation: -1.0 sampai 1.0 (BR-KB-04).
- Duplicate relation `(disease_id, symptom_id)` ditolak.

**Verifikasi Fase 4:**
```
./vendor/bin/pest tests/Feature/
```

---

## 3. Daftar Lengkap File yang Akan Dibuat / Diubah

### Dokumentasi (diubah)
1. `docs/BUSINESS_RULES.md` — Bagian 10 dikunci (5 poin)
2. `docs/DATABASE_SCHEMA.md` — Tambahkan `urgency_level`, `is_red_flag` pada diseases dan symptoms

### Fase 1 (15 file baru, 1 diubah)
- Migrations: 10 file
- Models: 11 file
- Seeder: 1 file
- Diubah: `database/migrations/0001_01_01_000000_create_users_table.php` (opsional)

### Fase 2 (7 file baru, 4 test file baru)
- DTO: 2 file
- Services: 6 file
- Unit tests: 4 file

### Fase 3 (7 file baru, 2 view baru, 1 route diubah)
- Actions: 2 file
- Livewire: 2 file
- Blade views: 3 file (termasuk halaman utama)
- Routes: 1 file diubah

### Fase 4 (10 action file baru, 9 Livewire file baru, banyak blade view, 6 test file baru)
- Actions: 8 file
- Livewire: 8 file
- Blade views: admin views (banyak)
- Feature tests: 6 file

---

## 4. Perintah Verifikasi Akhir

```bash
# Semua unit test CF
./vendor/bin/pest tests/Unit/ExpertSystem/

# Semua feature test
./vendor/bin/pest tests/Feature/

# Semua test
./vendor/bin/pest

# Pint formatter (opsional)
./vendor/bin/pint
```

---

## 5. Risiko dan Catatan

| Risiko | Mitigasi |
|---|---|
| Duplikasi CF Rule G01→P03 (-0.8 vs 0.4) dan G04→P04 (0.4 vs 0.8) di rulebase.md sudah dirapikan | Seeder menggunakan 53 pasangan unik, duplikasi dihapus |
| 8 pasangan gejala-penyakat disebut di info gejala tapi tidak ada di CF Rule table | Seeder hanya memasukkan pasangan yang ada di tabel CF Rule; yang tidak ada tidak ikut perhitungan |
| 4 baris CF Rule pertama (baris 565-568) tidak memiliki kolom penyakit eksplisit | Diasumsikan milik P01 (Selulitis Orbitalis), perlu konfirmasi jika hasil tidak sesuai |
| Aturan AND jangan menjadi filter yang menghapus kandidat parsial | RuleEvaluator hanya mencatat trace, DiagnosisEngine tetap hitung semua penyakit dengan evidence relevan |
| Deduplikasi opposing evidence `(disease_id, symptom_id)` | DiagnosisEngine melakukan deduplikasi sebelum masuk ke CertaintyFactorCalculator |
| Fallback penyebut nol pada rumus beda tanda | CertaintyFactorCalculator mengembalikan `0.0` jika `abs(denominator) < 1e-9` |
| Red-flag warning untuk P01, P07, P10 | Kolom `is_red_flag` pada `diseases`, dicek indipiden dari ranking CF |

---

## 6. Definition of Done (per Fase)

- [ ] Semua migration berhasil dijalankan (`php artisan migrate`)
- [ ] Seeder berhasil dijalankan dan data sesuai rulebase.md (10 penyakit, 41 gejala, 53 CF, 31 rule AND, 9 rule penolakan)
- [ ] Semua unit test Fase 2 lulus (`./vendor/bin/pest tests/Unit/ExpertSystem/`)
- [ ] Semua feature test Fase 4 lulus (`./vendor/bin/pest tests/Feature/`)
- [ ] Tidak ada error baru yang dikenal
- [ ] Diff diperiksa
- [ ] Dokumentasi diperbarui (BUSINESS_RULES.md, DATABASE_SCHEMA.md)

**Untuk melanjutkan ke implementasi, silakan switch ke agent yang mampu menulis kode dan menjalankan perintah mutasi.**