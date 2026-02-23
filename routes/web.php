<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;

Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::get('/skills', [PortfolioController::class, 'skills'])->name('skills');
Route::get('/projects', [PortfolioController::class, 'projects'])->name('projects');
Route::get('/project/{id}', [PortfolioController::class, 'projectDetail'])->name('project.detail');
Route::get('/about', [PortfolioController::class, 'about'])->name('about');
Route::get('/cv/customize', [PortfolioController::class, 'customizeCv'])->name('cv.customize');
Route::post('/cv/download', [PortfolioController::class, 'downloadCv'])->name('cv.download');
Route::get('/contact', [PortfolioController::class, 'contact'])->name('contact');
Route::post('/contact', [PortfolioController::class, 'sendMessage'])->name('contact.send');
