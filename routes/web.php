<?php

use App\Livewire\Public\ConsultationForm;
use App\Livewire\Public\ConsultationResult;

Route::view('/', 'pages::users.index')->name('home');

Route::get('/konsultasi', ConsultationForm::class)->name('consultation.form');
Route::get('/konsultasi/{publicId}/hasil', ConsultationResult::class)->name('consultation.result');
