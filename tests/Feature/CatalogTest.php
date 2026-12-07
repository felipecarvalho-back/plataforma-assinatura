<?php

use App\Enums\CourseLevel;
use App\Livewire\Pages\CourseCatalog;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Lesson;
use App\Models\Plan;
use Livewire\Livewire;

test('home page displays active plans and featured published courses', function () {
    $activePlan = Plan::factory()->create(['name' => 'Plano Dev Mensal', 'is_active' => true]);
    $inactivePlan = Plan::factory()->inactive()->create(['name' => 'Plano Oculto']);

    $category = Category::factory()->create(['name' => 'Back-end']);
    $publishedCourse = Course::factory()->published()->featured()->for($category)->create([
        'title' => 'APIs Resilientes com Laravel',
    ]);
    $draftCourse = Course::factory()->for($category)->create([
        'title' => 'Curso Rascunho Secreto',
        'is_published' => false,
    ]);

    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee($activePlan->name)
        ->assertDontSee($inactivePlan->name)
        ->assertSee($publishedCourse->title)
        ->assertDontSee($draftCourse->title);
});

test('catalog filters published courses by category, level, and search term', function () {
    $backend = Category::factory()->create(['name' => 'Back-end', 'slug' => 'backend']);
    $frontend = Category::factory()->create(['name' => 'Front-end', 'slug' => 'frontend']);

    $laravelCourse = Course::factory()->published()->for($backend)->create([
        'title' => 'Arquitetura Laravel Avançada',
        'level' => CourseLevel::Advanced,
    ]);
    $vueCourse = Course::factory()->published()->for($frontend)->create([
        'title' => 'Interfaces com Tailwind',
        'level' => CourseLevel::Beginner,
    ]);
    $unpublished = Course::factory()->for($backend)->create([
        'title' => 'Curso Não Publicado',
        'is_published' => false,
    ]);

    Livewire::test(CourseCatalog::class)
        ->assertSee($laravelCourse->title)
        ->assertSee($vueCourse->title)
        ->assertDontSee($unpublished->title)
        ->set('category', 'backend')
        ->assertSee($laravelCourse->title)
        ->assertDontSee($vueCourse->title)
        ->set('category', '')
        ->set('level', CourseLevel::Beginner->value)
        ->assertSee($vueCourse->title)
        ->assertDontSee($laravelCourse->title)
        ->set('level', '')
        ->set('search', 'Arquitetura')
        ->assertSee($laravelCourse->title)
        ->assertDontSee($vueCourse->title);
});

test('course detail page displays modules and lessons and blocks unpublished courses', function () {
    $published = Course::factory()->published()->create(['title' => 'Curso Visível']);
    $module = CourseModule::factory()->for($published)->create(['title' => 'Módulo 1']);
    $lesson = Lesson::factory()->freePreview()->for($module, 'module')->create([
        'title' => 'Aula Inaugural Gratuita',
    ]);

    $this->get(route('courses.show', $published))
        ->assertOk()
        ->assertSee($published->title)
        ->assertSee($module->title)
        ->assertSee($lesson->title);

    $draft = Course::factory()->create(['is_published' => false]);

    $this->get(route('courses.show', $draft))
        ->assertNotFound();
});
