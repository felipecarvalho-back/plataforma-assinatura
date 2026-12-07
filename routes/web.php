<?php

use App\Http\Controllers\Auth\LogoutController;
use App\Livewire\Admin\CategoryManager;
use App\Livewire\Admin\CourseCurriculumManager;
use App\Livewire\Admin\CourseManager;
use App\Livewire\Admin\DashboardPage as AdminDashboardPage;
use App\Livewire\Admin\PlanManager;
use App\Livewire\Auth\LoginPage;
use App\Livewire\Auth\RegisterPage;
use App\Livewire\Pages\CourseCatalog;
use App\Livewire\Pages\CourseShow;
use App\Livewire\Pages\HomePage;
use App\Livewire\Pages\PricingPage;
use App\Livewire\Student\CheckoutPage;
use App\Livewire\Student\DashboardPage as StudentDashboardPage;
use App\Livewire\Student\LessonPlayerPage;
use App\Livewire\Student\SubscriptionPage;
use Illuminate\Support\Facades\Route;

// Páginas públicas
Route::get('/', HomePage::class)->name('home');
Route::get('/cursos', CourseCatalog::class)->name('courses.index');
Route::get('/cursos/{course:slug}', CourseShow::class)->name('courses.show');
Route::get('/cursos/{course:slug}/aulas/{lesson:slug}', LessonPlayerPage::class)->name('lessons.show');
Route::get('/planos', PricingPage::class)->name('plans.index');

// Autenticação
Route::middleware('guest')->group(function (): void {
    Route::get('/entrar', LoginPage::class)->name('login');
    Route::get('/cadastro', RegisterPage::class)->name('register');
});

Route::post('/sair', LogoutController::class)
    ->middleware('auth')
    ->name('logout');

// Área do aluno e assinaturas
Route::middleware('auth')->group(function (): void {
    Route::get('/painel', StudentDashboardPage::class)->name('student.dashboard');
    Route::get('/minha-assinatura', SubscriptionPage::class)->name('student.subscription');
    Route::get('/assinatura/checkout/{plan:slug}', CheckoutPage::class)->name('subscriptions.checkout');
});

// Painel administrativo
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', AdminDashboardPage::class)->name('dashboard');
        Route::get('/planos', PlanManager::class)->name('plans');
        Route::get('/categorias', CategoryManager::class)->name('categories');
        Route::get('/cursos', CourseManager::class)->name('courses');
        Route::get('/cursos/{course}/conteudo', CourseCurriculumManager::class)->name('courses.curriculum');
    });
