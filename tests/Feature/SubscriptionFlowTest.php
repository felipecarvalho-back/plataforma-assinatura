<?php

use App\Enums\BillingCycle;
use App\Enums\SubscriptionStatus;
use App\Livewire\Student\CheckoutPage;
use App\Livewire\Student\SubscriptionPage;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Livewire\Livewire;

test('student can subscribe to a plan via checkout and replace previous active subscription', function () {
    $user = User::factory()->create();
    $oldPlan = Plan::factory()->create(['billing_cycle' => BillingCycle::Monthly]);
    $newPlan = Plan::factory()->yearly()->create(['name' => 'Pro Anual']);

    $previous = Subscription::factory()->for($user)->for($oldPlan)->create([
        'status' => SubscriptionStatus::Active,
        'ends_at' => now()->addDays(20),
    ]);

    $this->actingAs($user);

    Livewire::test(CheckoutPage::class, ['plan' => $newPlan])
        ->set('paymentMethod', 'pix')
        ->call('subscribe')
        ->assertRedirect(route('student.subscription'));

    $previous->refresh();
    expect($previous->status)->toBe(SubscriptionStatus::Expired)
        ->and($user->hasActiveSubscription())->toBeTrue()
        ->and($user->activeSubscription()?->plan_id)->toBe($newPlan->id);
});

test('student can cancel renewal and keep access until ends_at', function () {
    $user = User::factory()->create();
    $plan = Plan::factory()->create();

    $subscription = Subscription::factory()->for($user)->for($plan)->create([
        'status' => SubscriptionStatus::Active,
        'ends_at' => now()->addDays(15),
    ]);

    $this->actingAs($user);

    Livewire::test(SubscriptionPage::class)
        ->call('cancelSubscription')
        ->assertHasNoErrors();

    $subscription->refresh();
    expect($subscription->status)->toBe(SubscriptionStatus::Canceled)
        ->and($subscription->canceled_at)->not->toBeNull()
        ->and($user->hasActiveSubscription())->toBeTrue();

    $this->travel(16)->days();

    expect($user->hasActiveSubscription())->toBeFalse();
});
