<?php

use App\Enums\CourseLevel;
use App\Enums\SubscriptionStatus;
use App\Livewire\Admin\CourseCurriculumManager;
use App\Livewire\Admin\CourseManager;
use App\Livewire\Admin\StudentManager;
use App\Livewire\Admin\SubscriptionManager;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Lesson;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use App\Notifications\SubscriptionActivatedNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

test('scheduled subscriptions:expire command marks overdue subscriptions as expired', function () {
    $overdueActive = Subscription::factory()->create([
        'status' => SubscriptionStatus::Active,
        'ends_at' => now()->subMinute(),
    ]);
    $overdueCanceled = Subscription::factory()->create([
        'status' => SubscriptionStatus::Canceled,
        'ends_at' => now()->subHour(),
    ]);
    $validActive = Subscription::factory()->create([
        'status' => SubscriptionStatus::Active,
        'ends_at' => now()->addDays(10),
    ]);

    $this->artisan('subscriptions:expire')
        ->assertSuccessful();

    expect($overdueActive->fresh()?->status)->toBe(SubscriptionStatus::Expired)
        ->and($overdueCanceled->fresh()?->status)->toBe(SubscriptionStatus::Expired)
        ->and($validActive->fresh()?->status)->toBe(SubscriptionStatus::Active);
});

test('admin can grant courtesy subscription and revoke active subscriptions', function () {
    Notification::fake();

    $admin = User::factory()->admin()->create();
    $student = User::factory()->create();
    $plan = Plan::factory()->create(['is_active' => true]);

    $this->actingAs($admin);

    Livewire::test(StudentManager::class)
        ->call('selectForCourtesy', $student->id)
        ->set('courtesyPlanId', $plan->id)
        ->set('courtesyDays', 45)
        ->call('grantCourtesy')
        ->assertHasNoErrors();

    $subscription = $student->activeSubscription();
    expect($subscription)->not->toBeNull()
        ->and($subscription?->gateway)->toBe('courtesy');

    Notification::assertSentTo($student, SubscriptionActivatedNotification::class);

    Livewire::test(SubscriptionManager::class)
        ->call('revokeNow', $subscription->id)
        ->assertHasNoErrors();

    expect($student->fresh()?->hasActiveSubscription())->toBeFalse()
        ->and($subscription->fresh()?->status)->toBe(SubscriptionStatus::Expired);
});

test('admin can upload course thumbnail, upload lesson attachment, and reorder lessons', function () {
    Storage::fake('public');
    Storage::fake('local');

    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create();

    $this->actingAs($admin);

    $coverFile = UploadedFile::fake()->image('capa.jpg', 800, 450);

    Livewire::test(CourseManager::class)
        ->set('category_id', $category->id)
        ->set('title', 'Curso com Upload')
        ->set('slug', 'curso-com-upload')
        ->set('instructor_name', 'Felipe')
        ->set('level', CourseLevel::Beginner->value)
        ->set('estimated_hours', 6)
        ->set('summary', 'Resumo do curso')
        ->set('description', 'Descrição completa')
        ->set('thumbnailUpload', $coverFile)
        ->call('save')
        ->assertHasNoErrors();

    $course = Course::where('slug', 'curso-com-upload')->firstOrFail();
    expect($course->thumbnail_url)->not->toBeNull();
    Storage::disk('public')->assertExists((string) $course->thumbnail_url);

    $module = CourseModule::factory()->for($course)->create(['sort_order' => 1]);
    $lessonA = Lesson::factory()->for($module, 'module')->create(['title' => 'Aula A', 'sort_order' => 1]);
    $lessonB = Lesson::factory()->for($module, 'module')->create(['title' => 'Aula B', 'sort_order' => 2]);

    $pdfFile = UploadedFile::fake()->create('guia.pdf', 120, 'application/pdf');

    Livewire::test(CourseCurriculumManager::class, ['course' => $course])
        ->call('moveLesson', $lessonB->id, 'up')
        ->call('editLesson', $lessonA->id)
        ->set('lessonAttachment', $pdfFile)
        ->call('saveLesson')
        ->assertHasNoErrors();

    expect($lessonB->fresh()?->sort_order)->toBe(1)
        ->and($lessonA->fresh()?->sort_order)->toBe(2)
        ->and($lessonA->fresh()?->attachment_name)->toBe('guia.pdf');

    Storage::disk('local')->assertExists((string) $lessonA->fresh()?->attachment_path);
});
