<?php

use App\Livewire\Student\LessonPlayerPage;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Lesson;
use App\Models\LessonComment;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use App\Notifications\CertificateIssuedNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

test('completing all lessons in a course issues a certificate verifiable on public page', function () {
    Notification::fake();

    $student = User::factory()->create(['name' => 'Camila Engenheira']);
    $plan = Plan::factory()->create();
    Subscription::factory()->for($student)->for($plan)->create([
        'ends_at' => now()->addDays(30),
    ]);

    $course = Course::factory()->published()->create([
        'title' => 'Arquitetura Distribuída em PHP',
        'estimated_hours' => 16,
    ]);
    $module = CourseModule::factory()->for($course)->create();
    $lesson1 = Lesson::factory()->for($module, 'module')->create(['sort_order' => 1]);
    $lesson2 = Lesson::factory()->for($module, 'module')->create(['sort_order' => 2]);

    $this->actingAs($student);

    Livewire::test(LessonPlayerPage::class, ['course' => $course, 'lesson' => $lesson1])
        ->call('toggleComplete');

    expect(Certificate::where('user_id', $student->id)->exists())->toBeFalse();

    Livewire::test(LessonPlayerPage::class, ['course' => $course, 'lesson' => $lesson2])
        ->call('toggleComplete');

    $certificate = Certificate::where('user_id', $student->id)
        ->where('course_id', $course->id)
        ->first();

    expect($certificate)->not->toBeNull()
        ->and($certificate?->workload_hours)->toBe(16);

    Notification::assertSentTo($student, CertificateIssuedNotification::class);

    auth()->logout();

    $this->get(route('certificates.verify', $certificate->code))
        ->assertOk()
        ->assertSee('Certificado Autêntico Verificado')
        ->assertSee('Camila Engenheira')
        ->assertSee('Arquitetura Distribuída em PHP')
        ->assertSee($certificate->code);
});

test('lesson player renders sanitized markdown, youtube iframe, and protects attachment downloads', function () {
    Storage::fake('local');
    Storage::disk('local')->put('lessons/attachments/apostila.pdf', 'PDF-CONTENT');

    $course = Course::factory()->published()->create();
    $module = CourseModule::factory()->for($course)->create();
    $lesson = Lesson::factory()->for($module, 'module')->create([
        'is_free_preview' => false,
        'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        'content' => "## Tópico Técnico\n\n<script>alert('xss')</script>\n\nTexto seguro em **Markdown**.",
        'attachment_path' => 'lessons/attachments/apostila.pdf',
        'attachment_name' => 'apostila-laravel.pdf',
    ]);

    $freeUser = User::factory()->create();

    $this->actingAs($freeUser)
        ->get(route('lessons.attachment', [$course, $lesson]))
        ->assertForbidden();

    $subscriber = User::factory()->create();
    Subscription::factory()->for($subscriber)->for(Plan::factory())->create([
        'ends_at' => now()->addDays(30),
    ]);

    $this->actingAs($subscriber)
        ->get(route('lessons.show', [$course, $lesson]))
        ->assertOk()
        ->assertSee('https://www.youtube.com/embed/dQw4w9WgXcQ', false)
        ->assertSee('<h2>Tópico Técnico</h2>', false)
        ->assertDontSee('<script>alert', false);

    $this->actingAs($subscriber)
        ->get(route('lessons.attachment', [$course, $lesson]))
        ->assertOk()
        ->assertDownload('apostila-laravel.pdf');
});

test('authorized students and instructors can post, reply, and delete lesson comments', function () {
    $course = Course::factory()->published()->create();
    $module = CourseModule::factory()->for($course)->create();
    $lockedLesson = Lesson::factory()->for($module, 'module')->create([
        'is_free_preview' => false,
    ]);

    $nonSubscriber = User::factory()->create();
    $this->actingAs($nonSubscriber);

    Livewire::test(LessonPlayerPage::class, ['course' => $course, 'lesson' => $lockedLesson])
        ->set('commentBody', 'Tentando comentar sem assinatura')
        ->call('postComment')
        ->assertForbidden();

    $subscriber = User::factory()->create();
    Subscription::factory()->for($subscriber)->for(Plan::factory())->create([
        'ends_at' => now()->addDays(30),
    ]);

    $this->actingAs($subscriber);

    Livewire::test(LessonPlayerPage::class, ['course' => $course, 'lesson' => $lockedLesson])
        ->set('commentBody', 'Como funciona o retry exponencial?')
        ->call('postComment')
        ->assertHasNoErrors();

    $comment = LessonComment::where('lesson_id', $lockedLesson->id)->firstOrFail();

    $admin = User::factory()->admin()->create();
    $this->actingAs($admin);

    Livewire::test(LessonPlayerPage::class, ['course' => $course, 'lesson' => $lockedLesson])
        ->call('startReply', $comment->id)
        ->set('replyBody', 'Você define a propriedade backoff() no Job!')
        ->call('postReply')
        ->assertHasNoErrors()
        ->assertSee('Instrutor')
        ->assertSee('Você define a propriedade backoff() no Job!')
        ->call('deleteComment', $comment->id);

    expect(LessonComment::whereKey($comment->id)->exists())->toBeFalse();
});
