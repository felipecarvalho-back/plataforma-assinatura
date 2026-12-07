<?php

use App\Enums\UserRole;
use App\Livewire\Auth\LoginPage;
use App\Livewire\Auth\RegisterPage;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

test('user can register as student and is redirected to dashboard', function () {
    Livewire::test(RegisterPage::class)
        ->set('name', 'Novo Aluno')
        ->set('email', 'novo@devstream.test')
        ->set('password', 'segredo123')
        ->set('password_confirmation', 'segredo123')
        ->call('register')
        ->assertRedirect(route('student.dashboard'));

    $this->assertAuthenticated();

    $user = User::where('email', 'novo@devstream.test')->first();
    expect($user)->not->toBeNull()
        ->and($user?->role)->toBe(UserRole::Student);
});

test('user registering with selected plan is redirected to checkout', function () {
    $plan = Plan::factory()->create(['slug' => 'pro-anual', 'is_active' => true]);

    Livewire::withQueryParams(['plan' => $plan->slug])
        ->test(RegisterPage::class)
        ->set('name', 'Aluno Plano')
        ->set('email', 'plano@devstream.test')
        ->set('password', 'segredo123')
        ->set('password_confirmation', 'segredo123')
        ->call('register')
        ->assertRedirect(route('subscriptions.checkout', $plan));
});

test('user can login with valid credentials, fails with invalid credentials, and can logout', function () {
    $user = User::factory()->create([
        'email' => 'login@devstream.test',
        'password' => Hash::make('password123'),
    ]);

    Livewire::test(LoginPage::class)
        ->set('email', $user->email)
        ->set('password', 'wrong-password')
        ->call('authenticate')
        ->assertHasErrors('email');

    $this->assertGuest();

    Livewire::test(LoginPage::class)
        ->set('email', $user->email)
        ->set('password', 'password123')
        ->call('authenticate')
        ->assertRedirect(route('student.dashboard'));

    $this->assertAuthenticatedAs($user);

    $this->post(route('logout'))
        ->assertRedirect(route('home'));

    $this->assertGuest();
});
