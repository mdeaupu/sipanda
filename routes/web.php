<?php

use App\Http\Controllers\Admin\LoginController;
use App\Livewire\Admin\CfRuleForm;
use App\Livewire\Admin\CfRuleIndex;
use App\Livewire\Admin\ConsultationHistoryDetail;
use App\Livewire\Admin\ConsultationHistoryIndex;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\DiseaseForm;
use App\Livewire\Admin\DiseaseIndex;
use App\Livewire\Admin\SymptomForm;
use App\Livewire\Admin\SymptomIndex;
use App\Livewire\Public\ConsultationForm;
use App\Livewire\Public\ConsultationResult;
use Illuminate\Support\Facades\Route;

Route::view('/', 'pages::users.index')->name('home');

Route::get('/konsultasi', ConsultationForm::class)->name('consultation.form');
Route::get('/konsultasi/{publicId}/hasil', ConsultationResult::class)->name('consultation.result');

// Admin login (tidak memerlukan autentikasi)
Route::get('/admin/login', [LoginController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [LoginController::class, 'store'])
    ->name('admin.login.store')
    ->middleware('throttle:5,1');
Route::post('/admin/logout', [LoginController::class, 'destroy'])->name('admin.logout');

// Alias route 'login' untuk middleware Authenticate bawaan Laravel
Route::redirect('/login', '/admin/login')->name('login');

// Admin area terlindungi: autentikasi + role admin aktif
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Dashboard::class)->name('dashboard');

    Route::get('/penyakit', DiseaseIndex::class)->name('diseases.index');
    Route::get('/penyakit/tambah', DiseaseForm::class)->name('diseases.create');
    Route::get('/penyakit/{disease}/edit', DiseaseForm::class)->name('diseases.edit');

    Route::get('/gejala', SymptomIndex::class)->name('symptoms.index');
    Route::get('/gejala/tambah', SymptomForm::class)->name('symptoms.create');
    Route::get('/gejala/{symptom}/edit', SymptomForm::class)->name('symptoms.edit');

    Route::get('/aturan', CfRuleIndex::class)->name('cf-rules.index');
    Route::get('/aturan/tambah', CfRuleForm::class)->name('cf-rules.create');
    Route::get('/aturan/{rule}/edit', CfRuleForm::class)->name('cf-rules.edit');

    Route::get('/riwayat', ConsultationHistoryIndex::class)->name('consultations.index');
    Route::get('/riwayat/{consultation}', ConsultationHistoryDetail::class)->name('consultations.show');
});
