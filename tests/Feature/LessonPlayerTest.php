<?php

use App\Livewire\Student\LessonPlayerPage;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Lesson;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Livewire\Livewire;

test('guest and non-subscribed user can watch free preview lesson', function () {
    $course = Course::factory()->published()->create();
    $module = CourseModule::factory()->for($course)->create();
    $freeLesson = Lesson::factory()->freePreview()->for($module, 'module')->create([
        'title' => 'Aula Aberta',
        'content' => 'Conteúdo exclusivo da prévia liberada.',
        'video_url' => 'https://cdn.devstream.test/free-preview.mp4',
    ]);

    $this->get(route('lessons.show', [$course, $freeLesson]))
        ->assertOk()
        ->assertSee($freeLesson->title)
        ->assertSee('Conteúdo exclusivo da prévia liberada.');
});

test('non-subscribed user sees paywall on locked lesson and cannot toggle completion', function () {
    $user = User::factory()->create();
    $course = Course::factory()->published()->create();
    $module = CourseModule::factory()->for($course)->create();
    $lockedLesson = Lesson::factory()->for($module, 'module')->create([
        'is_free_preview' => false,
        'content' => 'CONTEUDO_SECRETO_ASSINANTES',
        'video_url' => 'https://cdn.devstream.test/locked-secret.mp4',
    ]);

    $this->actingAs($user)
        ->get(route('lessons.show', [$course, $lockedLesson]))
        ->assertOk()
        ->assertSee('Aula exclusiva para assinantes DevStream')
        ->assertDontSee('CONTEUDO_SECRETO_ASSINANTES')
        ->assertDontSee('https://cdn.devstream.test/locked-secret.mp4');

    $this->actingAs($user);

    Livewire::test(LessonPlayerPage::class, ['course' => $course, 'lesson' => $lockedLesson])
        ->call('toggleComplete')
        ->assertForbidden();
});

test('active subscriber can watch locked lesson and toggle completion progress', function () {
    $user = User::factory()->create();
    $plan = Plan::factory()->create();
    Subscription::factory()->for($user)->for($plan)->create([
        'ends_at' => now()->addDays(30),
    ]);

    $course = Course::factory()->published()->create();
    $module = CourseModule::factory()->for($course)->create();
    $lessonOne = Lesson::factory()->freePreview()->for($module, 'module')->create(['sort_order' => 1]);
    $lessonTwo = Lesson::factory()->for($module, 'module')->create([
        'is_free_preview' => false,
        'content' => 'Conteúdo técnico completo para assinantes.',
        'sort_order' => 2,
    ]);

    $this->actingAs($user);

    Livewire::test(LessonPlayerPage::class, ['course' => $course, 'lesson' => $lessonTwo])
        ->assertSee('Conteúdo técnico completo para assinantes.')
        ->call('toggleComplete');

    expect($course->completionPercentageFor($user))->toBe(50);

    Livewire::test(LessonPlayerPage::class, ['course' => $course, 'lesson' => $lessonTwo])
        ->call('toggleComplete');

    expect($course->completionPercentageFor($user))->toBe(0)
        ->and($lessonOne->id)->not->toBe($lessonTwo->id);
});
