<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Disease;
use App\Models\DiseaseSymptomRule;
use App\Models\LogicRule;
use App\Models\LogicRuleCondition;
use App\Models\Symptom;
use Illuminate\Database\Seeder;

class KnowledgeBaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedDiseases();
        $this->seedSymptoms();
        $this->seedDiseaseSymptomRules();
        $this->seedLogicRules();

        $this->assertRecordCounts();
    }

    protected function seedDiseases(): void
    {
        $diseases = [
            ['code' => 'P01', 'name' => 'Selulitis Orbitalis', 'urgency_level' => 'tinggi', 'is_red_flag' => true],
            ['code' => 'P02', 'name' => 'Glaukoma', 'urgency_level' => 'tinggi', 'is_red_flag' => false],
            ['code' => 'P03', 'name' => 'Katarak', 'urgency_level' => 'sedang', 'is_red_flag' => false],
            ['code' => 'P04', 'name' => 'Konjungtivitis', 'urgency_level' => 'rendu', 'is_red_flag' => false],
            ['code' => 'P05', 'name' => 'Uveitis', 'urgency_level' => 'tinggi', 'is_red_flag' => false],
            ['code' => 'P06', 'name' => 'Degenerasi Makula', 'urgency_level' => 'sedang', 'is_red_flag' => false],
            ['code' => 'P07', 'name' => 'Ablasio Retina', 'urgency_level' => 'tinggi', 'is_red_flag' => true],
            ['code' => 'P08', 'name' => 'Pterygium', 'urgency_level' => 'rendu', 'is_red_flag' => false],
            ['code' => 'P09', 'name' => 'Miopia', 'urgency_level' => 'rendu', 'is_red_flag' => false],
            ['code' => 'P10', 'name' => 'Oftalmia Neonatorum', 'urgency_level' => 'tinggi', 'is_red_flag' => true],
        ];

        foreach ($diseases as $data) {
            Disease::updateOrCreate(
                ['code' => $data['code']],
                [
                    'name' => $data['name'],
                    'affected_part' => null,
                    'causes' => null,
                    'description' => null,
                    'general_handling' => null,
                    'urgency_level' => $data['urgency_level'],
                    'is_active' => true,
                    'is_red_flag' => $data['is_red_flag'],
                ]
            );
        }
    }

    protected function seedSymptoms(): void
    {
        $symptoms = [
            ['code' => 'G01', 'name' => 'Mata nyeri hebat', 'question' => 'Apakah mata Anda terasa sangat nyeri?'],
            ['code' => 'G02', 'name' => 'Mata menonjol', 'question' => 'Apakah bola mata Anda tampak menonjol?'],
            ['code' => 'G03', 'name' => 'Penglihatan kabur', 'question' => 'Apakah penglihatan Anda terlihat kabur?'],
            ['code' => 'G04', 'name' => 'Peka terhadap cahaya', 'question' => 'Apakah mata Anda terasa tidak nyaman ketika terkena cahaya?'],
            ['code' => 'G05', 'name' => 'Mata merah', 'question' => 'Apakah mata Anda tampak merah?'],
            ['code' => 'G06', 'name' => 'Mata berair', 'question' => 'Apakah mata Anda sering berair?'],
            ['code' => 'G07', 'name' => 'Mata perih', 'question' => 'Apakah mata Anda terasa perih?'],
            ['code' => 'G08', 'name' => 'Mata gatal', 'question' => 'Apakah mata Anda terasa gatal?'],
            ['code' => 'G09', 'name' => 'Kelopak mata membengkak', 'question' => 'Apakah kelopak mata Anda membengkak?'],
            ['code' => 'G10', 'name' => 'Mata ungu', 'question' => 'Apakah mata atau area sekitar mata Anda tampak keunguan?'],
            ['code' => 'G11', 'name' => 'Mata sakit', 'question' => 'Apakah mata Anda terasa sakit?'],
            ['code' => 'G12', 'name' => 'Air mata berlebihan', 'question' => 'Apakah mata Anda mengeluarkan air mata secara berlebihan?'],
            ['code' => 'G13', 'name' => 'Mata tegang', 'question' => 'Apakah mata Anda terasa tegang?'],
            ['code' => 'G14', 'name' => 'Mata meradang', 'question' => 'Apakah mata Anda tampak meradang?'],
            ['code' => 'G15', 'name' => 'Mata kering', 'question' => 'Apakah mata Anda terasa kering?'],
            ['code' => 'G16', 'name' => 'Mata iritasi', 'question' => 'Apakah mata Anda terasa iritasi?'],
            ['code' => 'G17', 'name' => 'Mata nyeri bila ditekan', 'question' => 'Apakah mata Anda terasa nyeri ketika ditekan?'],
            ['code' => 'G18', 'name' => 'Demam', 'question' => 'Apakah Anda sedang demam?'],
            ['code' => 'G19', 'name' => 'Menekan kedipan berlebihan', 'question' => 'Apakah Anda mengalami kedipan mata yang berlebihan?'],
            ['code' => 'G20', 'name' => 'Pada siang hari penglihatan menurun', 'question' => 'Apakah penglihatan Anda menurun pada siang hari?'],
            ['code' => 'G21', 'name' => 'Pergerakan mata terbatas', 'question' => 'Apakah Anda sulit menggerakkan bola mata ke segala arah?'],
            ['code' => 'G22', 'name' => 'Mata tampak mengkilat', 'question' => 'Apakah mata Anda tampak mengkilat?'],
            ['code' => 'G23', 'name' => 'Bola mata membengkak dan tampak berkabut', 'question' => 'Apakah bola mata Anda membengkak dan tampak berkabut?'],
            ['code' => 'G24', 'name' => 'Sumber cahaya berwarna pelangi bila memandang lampu neon', 'question' => 'Apakah Anda melihat lingkaran seperti pelangi di sekitar lampu neon?'],
            ['code' => 'G25', 'name' => 'Penglihatan yang tadinya kabur lama-kelamaan menjadi normal', 'question' => 'Apakah penglihatan kabur Anda lama-kelamaan kembali normal dengan sendirinya?'],
            ['code' => 'G26', 'name' => 'Malam hari kesulitan melihat', 'question' => 'Apakah Anda kesulitan melihat pada malam hari?'],
            ['code' => 'G27', 'name' => 'Mata silau akan cahaya', 'question' => 'Apakah mata Anda mudah silau terhadap cahaya?'],
            ['code' => 'G28', 'name' => 'Sering ganti kacamata', 'question' => 'Apakah Anda sering berganti ukuran kacamata?'],
            ['code' => 'G29', 'name' => 'Lensa mata membengkak', 'question' => 'Apakah lensa mata Anda didiagnosis membengkak?'],
            ['code' => 'G30', 'name' => 'Berbentuk keropeng pada kelopak mata ketika bangun pada siang hari', 'question' => 'Apakah terdapat keropeng pada kelopak mata ketika Anda bangun?'],
            ['code' => 'G31', 'name' => 'Mata mempersempit, perubahan bentuk', 'question' => 'Apakah pupil atau bentuk mata Anda tampak menyempit atau berubah?'],
            ['code' => 'G32', 'name' => 'Benjolan pada mata bagian atas atau bawah', 'question' => 'Apakah terdapat benjolan pada mata bagian atas atau bawah?'],
            ['code' => 'G33', 'name' => 'Gangguan penglihatan pada salah satu mata', 'question' => 'Apakah gangguan penglihatan hanya terjadi pada salah satu mata?'],
            ['code' => 'G34', 'name' => 'Garis mata lurus terlihat bergelombang', 'question' => 'Apakah garis lurus tampak bergelombang di penglihatan Anda?'],
            ['code' => 'G35', 'name' => 'Mata tidak nyeri', 'question' => 'Apakah mata Anda tidak terasa nyeri?'],
            ['code' => 'G36', 'name' => 'Mata melihat melayang-layang', 'question' => 'Apakah Anda melihat bintik atau bayangan yang melayang-layang?'],
            ['code' => 'G37', 'name' => 'Mata melihat kilatan cahaya', 'question' => 'Apakah Anda melihat kilatan cahaya tanpa ada sumber cahaya?'],
            ['code' => 'G38', 'name' => 'Seperti ada benda asing di mata', 'question' => 'Apakah mata terasa seperti ada benda asing?'],
            ['code' => 'G39', 'name' => 'Sakit kepala', 'question' => 'Apakah Anda mengalami sakit kepala?'],
            ['code' => 'G40', 'name' => 'Riwayat penyakit menular seksual pada ibu', 'question' => 'Apakah ibu bayi memiliki riwayat penyakit menular seksual?'],
            ['code' => 'G41', 'name' => 'Mata membengkak', 'question' => 'Apakah mata Anda membengkak?'],
        ];

        foreach ($symptoms as $data) {
            Symptom::updateOrCreate(
                ['code' => $data['code']],
                [
                    'name' => $data['name'],
                    'description' => null,
                    'question' => $data['question'],
                    'is_active' => true,
                    'is_red_flag' => false,
                ]
            );
        }
    }

    protected function seedDiseaseSymptomRules(): void
    {
        // 52 unique disease_symptom_rule pairs from rulebase.md CF table.
        // Duplicates removed: G01->P03 (kept 0.4), G04->P04 (kept 0.8).
        $rules = [
            // P01 Selulitis Orbitalis (9 rules)
            ['disease' => 'P01', 'symptom' => 'G01', 'cf' => '1.000'],
            ['disease' => 'P01', 'symptom' => 'G02', 'cf' => '1.000'],
            ['disease' => 'P01', 'symptom' => 'G21', 'cf' => '1.000'],
            ['disease' => 'P01', 'symptom' => 'G09', 'cf' => '1.000'],
            ['disease' => 'P01', 'symptom' => 'G22', 'cf' => '-1.000'],
            ['disease' => 'P01', 'symptom' => 'G05', 'cf' => '1.000'],
            ['disease' => 'P01', 'symptom' => 'G10', 'cf' => '-1.000'],
            ['disease' => 'P01', 'symptom' => 'G18', 'cf' => '0.400'],
            ['disease' => 'P01', 'symptom' => 'G23', 'cf' => '0.400'],

            // P02 Glaukoma (7 rules)
            ['disease' => 'P02', 'symptom' => 'G24', 'cf' => '1.000'],
            ['disease' => 'P02', 'symptom' => 'G11', 'cf' => '1.000'],
            ['disease' => 'P02', 'symptom' => 'G41', 'cf' => '-0.400'],
            ['disease' => 'P02', 'symptom' => 'G25', 'cf' => '-1.000'],
            ['disease' => 'P02', 'symptom' => 'G19', 'cf' => '-0.600'],
            ['disease' => 'P02', 'symptom' => 'G26', 'cf' => '-0.600'],
            ['disease' => 'P02', 'symptom' => 'G20', 'cf' => '0.600'],

            // P03 Katarak (5 rules)
            ['disease' => 'P03', 'symptom' => 'G27', 'cf' => '0.800'],
            ['disease' => 'P03', 'symptom' => 'G28', 'cf' => '0.600'],
            ['disease' => 'P03', 'symptom' => 'G01', 'cf' => '0.400'],
            ['disease' => 'P03', 'symptom' => 'G29', 'cf' => '0.400'],
            ['disease' => 'P03', 'symptom' => 'G06', 'cf' => '1.000'],

            // P04 Konjungtivitis (5 rules)
            ['disease' => 'P04', 'symptom' => 'G08', 'cf' => '0.400'],
            ['disease' => 'P04', 'symptom' => 'G03', 'cf' => '-0.800'],
            ['disease' => 'P04', 'symptom' => 'G04', 'cf' => '0.800'],
            ['disease' => 'P04', 'symptom' => 'G30', 'cf' => '0.400'],
            ['disease' => 'P04', 'symptom' => 'G06', 'cf' => '0.600'],

            // P05 Uveitis (4 rules)
            ['disease' => 'P05', 'symptom' => 'G14', 'cf' => '0.600'],
            ['disease' => 'P05', 'symptom' => 'G31', 'cf' => '0.600'],
            ['disease' => 'P05', 'symptom' => 'G32', 'cf' => '-1.000'],
            ['disease' => 'P05', 'symptom' => 'G33', 'cf' => '0.800'],

            // P06 Degenerasi Makula (3 rules)
            ['disease' => 'P06', 'symptom' => 'G34', 'cf' => '0.400'],
            ['disease' => 'P06', 'symptom' => 'G35', 'cf' => '1.000'],
            ['disease' => 'P06', 'symptom' => 'G03', 'cf' => '0.800'],

            // P07 Ablasio Retina (6 rules)
            ['disease' => 'P07', 'symptom' => 'G13', 'cf' => '-0.800'],
            ['disease' => 'P07', 'symptom' => 'G36', 'cf' => '0.600'],
            ['disease' => 'P07', 'symptom' => 'G37', 'cf' => '0.600'],
            ['disease' => 'P07', 'symptom' => 'G03', 'cf' => '0.400'],
            ['disease' => 'P07', 'symptom' => 'G05', 'cf' => '0.600'],
            ['disease' => 'P07', 'symptom' => 'G06', 'cf' => '0.600'],

            // P08 Pterygium (5 rules)
            ['disease' => 'P08', 'symptom' => 'G15', 'cf' => '0.600'],
            ['disease' => 'P08', 'symptom' => 'G16', 'cf' => '0.600'],
            ['disease' => 'P08', 'symptom' => 'G32', 'cf' => '-0.800'],
            ['disease' => 'P08', 'symptom' => 'G38', 'cf' => '0.800'],
            ['disease' => 'P08', 'symptom' => 'G01', 'cf' => '-1.000'],

            // P09 Miopia (5 rules)
            ['disease' => 'P09', 'symptom' => 'G07', 'cf' => '0.400'],
            ['disease' => 'P09', 'symptom' => 'G39', 'cf' => '0.400'],
            ['disease' => 'P09', 'symptom' => 'G12', 'cf' => '-0.600'],
            ['disease' => 'P09', 'symptom' => 'G03', 'cf' => '0.600'],
            ['disease' => 'P09', 'symptom' => 'G05', 'cf' => '0.600'],

            // P10 Oftalmia Neonatorum (3 rules)
            ['disease' => 'P10', 'symptom' => 'G09', 'cf' => '0.600'],
            ['disease' => 'P10', 'symptom' => 'G17', 'cf' => '0.400'],
            ['disease' => 'P10', 'symptom' => 'G40', 'cf' => '0.800'],
        ];

        foreach ($rules as $rule) {
            $disease = Disease::where('code', $rule['disease'])->firstOrFail();
            $symptom = Symptom::where('code', $rule['symptom'])->firstOrFail();

            DiseaseSymptomRule::updateOrCreate(
                ['disease_id' => $disease->id, 'symptom_id' => $symptom->id],
                [
                    'cf_rule' => $rule['cf'],
                    'source_note' => '051216_UPDATE_RULEBASE',
                    'is_active' => true,
                ]
            );
        }
    }

    protected function seedLogicRules(): void
    {
        // 31 diagnosis AND rules
        $diagnosisRules = [
            ['code' => 'R01', 'type' => 'diagnosis', 'disease' => 'P01', 'cf' => null, 'conditions' => ['G01', 'G02']],
            ['code' => 'R02', 'type' => 'diagnosis', 'disease' => 'P02', 'cf' => null, 'conditions' => ['G11', 'G24']],
            ['code' => 'R03', 'type' => 'diagnosis', 'disease' => 'P03', 'cf' => null, 'conditions' => ['G20', 'G27']],
            ['code' => 'R04', 'type' => 'diagnosis', 'disease' => 'P04', 'cf' => null, 'conditions' => ['G01', 'G06']],
            ['code' => 'R05', 'type' => 'diagnosis', 'disease' => 'P05', 'cf' => null, 'conditions' => ['G04', 'G06']],
            ['code' => 'R06', 'type' => 'diagnosis', 'disease' => 'P06', 'cf' => null, 'conditions' => ['G33', 'G35']],
            ['code' => 'R07', 'type' => 'diagnosis', 'disease' => 'P07', 'cf' => null, 'conditions' => ['G03', 'G36']],
            ['code' => 'R08', 'type' => 'diagnosis', 'disease' => 'P08', 'cf' => null, 'conditions' => ['G05', 'G38']],
            ['code' => 'R09', 'type' => 'diagnosis', 'disease' => 'P09', 'cf' => null, 'conditions' => ['G07', 'G39']],
            ['code' => 'R10', 'type' => 'diagnosis', 'disease' => 'P10', 'cf' => null, 'conditions' => ['G03', 'G40']],
            ['code' => 'R11', 'type' => 'diagnosis', 'disease' => 'P01', 'cf' => null, 'conditions' => ['G01', 'G02', 'G05']],
            ['code' => 'R12', 'type' => 'diagnosis', 'disease' => 'P03', 'cf' => null, 'conditions' => ['G20', 'G27', 'G28']],
            ['code' => 'R13', 'type' => 'diagnosis', 'disease' => 'P04', 'cf' => null, 'conditions' => ['G01', 'G04', 'G06']],
            ['code' => 'R14', 'type' => 'diagnosis', 'disease' => 'P05', 'cf' => null, 'conditions' => ['G04', 'G06', 'G14']],
            ['code' => 'R15', 'type' => 'diagnosis', 'disease' => 'P06', 'cf' => null, 'conditions' => ['G33', 'G34', 'G35']],
            ['code' => 'R16', 'type' => 'diagnosis', 'disease' => 'P07', 'cf' => null, 'conditions' => ['G03', 'G36', 'G37']],
            ['code' => 'R17', 'type' => 'diagnosis', 'disease' => 'P08', 'cf' => null, 'conditions' => ['G05', 'G06', 'G38']],
            ['code' => 'R18', 'type' => 'diagnosis', 'disease' => 'P10', 'cf' => null, 'conditions' => ['G03', 'G05', 'G40']],
            ['code' => 'R19', 'type' => 'diagnosis', 'disease' => 'P01', 'cf' => null, 'conditions' => ['G01', 'G02', 'G05', 'G09']],
            ['code' => 'R20', 'type' => 'diagnosis', 'disease' => 'P03', 'cf' => null, 'conditions' => ['G20', 'G27', 'G28', 'G29']],
            ['code' => 'R21', 'type' => 'diagnosis', 'disease' => 'P04', 'cf' => null, 'conditions' => ['G01', 'G04', 'G06', 'G08']],
            ['code' => 'R22', 'type' => 'diagnosis', 'disease' => 'P05', 'cf' => null, 'conditions' => ['G04', 'G06', 'G14', 'G31']],
            ['code' => 'R23', 'type' => 'diagnosis', 'disease' => 'P08', 'cf' => null, 'conditions' => ['G05', 'G06', 'G15', 'G38']],
            ['code' => 'R24', 'type' => 'diagnosis', 'disease' => 'P10', 'cf' => null, 'conditions' => ['G03', 'G05', 'G09', 'G40']],
            ['code' => 'R25', 'type' => 'diagnosis', 'disease' => 'P01', 'cf' => null, 'conditions' => ['G01', 'G02', 'G05', 'G09', 'G21']],
            ['code' => 'R26', 'type' => 'diagnosis', 'disease' => 'P04', 'cf' => null, 'conditions' => ['G01', 'G04', 'G06', 'G08', 'G30']],
            ['code' => 'R27', 'type' => 'diagnosis', 'disease' => 'P08', 'cf' => null, 'conditions' => ['G05', 'G06', 'G15', 'G16', 'G38']],
            ['code' => 'R28', 'type' => 'diagnosis', 'disease' => 'P10', 'cf' => null, 'conditions' => ['G03', 'G05', 'G09', 'G17', 'G40']],
            ['code' => 'R29', 'type' => 'diagnosis', 'disease' => 'P01', 'cf' => null, 'conditions' => ['G01', 'G02', 'G05', 'G09', 'G18', 'G21']],
            ['code' => 'R30', 'type' => 'diagnosis', 'disease' => 'P08', 'cf' => null, 'conditions' => ['G03', 'G05', 'G06', 'G15', 'G16', 'G38']],
            ['code' => 'R31', 'type' => 'diagnosis', 'disease' => 'P01', 'cf' => null, 'conditions' => ['G01', 'G02', 'G05', 'G09', 'G18', 'G21', 'G23']],
        ];

        // 9 rejection rules
        $rejectionRules = [
            ['code' => 'R32', 'type' => 'rejection', 'disease' => 'P01', 'cf' => '-1.000', 'conditions' => ['G10'], 'negated' => true],
            ['code' => 'R33', 'type' => 'rejection', 'disease' => 'P01', 'cf' => '-1.000', 'conditions' => ['G22'], 'negated' => true],
            ['code' => 'R34', 'type' => 'rejection', 'disease' => 'P02', 'cf' => '-1.000', 'conditions' => ['G25'], 'negated' => true],
            ['code' => 'R35', 'type' => 'rejection', 'disease' => 'P05', 'cf' => '-1.000', 'conditions' => ['G32'], 'negated' => true],
            ['code' => 'R36', 'type' => 'rejection', 'disease' => 'P09', 'cf' => '-1.000', 'conditions' => ['G01'], 'negated' => true],
            ['code' => 'R37', 'type' => 'rejection', 'disease' => 'P03', 'cf' => '-0.800', 'conditions' => ['G01'], 'negated' => true],
            ['code' => 'R38', 'type' => 'rejection', 'disease' => 'P04', 'cf' => '-0.800', 'conditions' => ['G03'], 'negated' => true],
            ['code' => 'R39', 'type' => 'rejection', 'disease' => 'P07', 'cf' => '-0.800', 'conditions' => ['G13'], 'negated' => true],
            ['code' => 'R40', 'type' => 'rejection', 'disease' => 'P08', 'cf' => '-0.800', 'conditions' => ['G32'], 'negated' => true],
        ];

        $allRules = array_merge($diagnosisRules, $rejectionRules);

        foreach ($allRules as $index => $ruleData) {
            $disease = Disease::where('code', $ruleData['disease'])->firstOrFail();

            $logicRule = LogicRule::updateOrCreate(
                ['rule_code' => $ruleData['code']],
                [
                    'rule_type' => $ruleData['type'],
                    'disease_id' => $disease->id,
                    'consequent_is_negated' => $ruleData['negated'] ?? false,
                    'cf_rule' => $ruleData['cf'],
                    'description' => null,
                    'source_reference' => '051216_UPDATE_RULEBASE',
                    'is_active' => true,
                ]
            );

            foreach ($ruleData['conditions'] as $position => $symptomCode) {
                $symptom = Symptom::where('code', $symptomCode)->firstOrFail();

                LogicRuleCondition::updateOrCreate(
                    ['logic_rule_id' => $logicRule->id, 'position' => $position + 1],
                    [
                        'symptom_id' => $symptom->id,
                        'operator' => 'AND',
                    ]
                );
            }
        }
    }

    protected function assertRecordCounts(): void
    {
        $diseaseCount = Disease::count();
        $symptomCount = Symptom::count();
        $dsrCount = DiseaseSymptomRule::count();
        $lrCount = LogicRule::count();
        $lrcCount = LogicRuleCondition::count();

        if ($diseaseCount !== 10) {
            throw new \RuntimeException("Seeder assertion failed: expected 10 diseases, got {$diseaseCount}");
        }
        if ($symptomCount !== 41) {
            throw new \RuntimeException("Seeder assertion failed: expected 41 symptoms, got {$symptomCount}");
        }
        if ($dsrCount !== 52) {
            throw new \RuntimeException("Seeder assertion failed: expected 52 disease_symptom_rules, got {$dsrCount}");
        }
        if ($lrCount !== 40) {
            throw new \RuntimeException("Seeder assertion failed: expected 40 logic_rules (31 diagnosis + 9 rejection), got {$lrCount}");
        }
        if ($lrcCount !== 116) {
            throw new \RuntimeException("Seeder assertion failed: expected 116 logic_rule_conditions, got {$lrcCount}");
        }
    }
}
