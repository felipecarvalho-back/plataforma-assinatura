<?php

use App\Enums\BillingCycle;
use App\Enums\CourseLevel;
use App\Livewire\Admin\CourseCurriculumManager;
use App\Livewire\Admin\CourseManager;
use App\Livewire\Admin\PlanManager;
use App\Models\Category;
use App\Models\Course;
use App\Models\Plan;
use App\Models\User;
use Livewire\Livewire;

test('student cannot access admin routes', function () {
    $student = User::factory()->create();

    $this->actingAs($student)->get(route('admin.dashboard'))->assertForbidden();
    $this->actingAs($student)->get(route('admin.plans'))->assertForbidden();
    $this->actingAs($student)->get(route('admin.courses'))->assertForbidden();
});

test('admin can manage plans, courses, modules, and lessons', function () {
    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create(['name' => 'DevOps']);

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk();

    Livewire::test(PlanManager::class)
        ->set('name', 'Plano Enterprise')
        ->set('slug', 'plano-enterprise')
        ->set('priceReais', '129,90')
        ->set('billing_cycle', BillingCycle::Monthly->value)
        ->set('featuresText', "Acesso total\nMentoria mensal")
        ->call('save')
        ->assertHasNoErrors();

    expect(Plan::where('slug', 'plano-enterprise')->first()?->price_cents)->toBe(12990);

    Livewire::test(CourseManager::class)
        ->set('category_id', $category->id)
        ->set('title', 'Kubernetes em Produção')
        ->set('slug', 'kubernetes-em-producao')
        ->set('instructor_name', 'Felipe Admin')
        ->set('level', CourseLevel::Intermediate->value)
        ->set('estimated_hours', 12)
        ->set('summary', 'Orquestração de containers em escala.')
        ->set('description', 'Curso completo de Kubernetes.')
        ->set('is_published', true)
        ->call('save')
        ->assertHasNoErrors();

    $course = Course::where('slug', 'kubernetes-em-producao')->firstOrFail();

    Livewire::test(CourseCurriculumManager::class, ['course' => $course])
        ->set('moduleTitle', 'Pods e Deployments')
        ->set('moduleSortOrder', 1)
        ->call('addModule')
        ->assertHasNoErrors();

    $module = $course->modules()->firstOrFail();

    Livewire::test(CourseCurriculumManager::class, ['course' => $course])
        ->set('lessonModuleId', $module->id)
        ->set('lessonTitle', 'Criando seu primeiro Pod')
        ->set('lessonSlug', 'criando-seu-primeiro-pod')
        ->set('lessonDurationMinutes', 18)
        ->set('lessonIsFreePreview', true)
        ->set('lessonContent', 'Conteúdo da aula de Kubernetes')
        ->call('saveLesson')
        ->assertHasNoErrors();

    expect($module->lessons()->where('slug', 'criando-seu-primeiro-pod')->exists())->toBeTrue();
});
