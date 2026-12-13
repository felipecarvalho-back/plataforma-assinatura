<?php

use App\Livewire\Auth\ForgotPasswordPage;
use App\Livewire\Auth\ResetPasswordPage;
use App\Livewire\Auth\VerifyEmailPage;
use App\Livewire\Student\ProfilePage;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;

test('user can request password reset link and reset password', function () {
    Notification::fake();

    $user = User::factory()->create([
        'email' => 'recuperar@devstream.test',
    ]);

    Livewire::test(ForgotPasswordPage::class)
        ->set('email', $user->email)
        ->call('sendResetLink')
        ->assertHasNoErrors();

    Notification::assertSentTo($user, ResetPassword::class);

    $token = Password::broker()->createToken($user);

    Livewire::withQueryParams(['email' => $user->email])
        ->test(ResetPasswordPage::class, ['token' => $token])
        ->set('password', 'novaSenhaSegura123')
        ->set('password_confirmation', 'novaSenhaSegura123')
        ->call('resetPassword')
        ->assertRedirect(route('login'));

    $user->refresh();
    expect(Hash::check('novaSenhaSegura123', $user->password))->toBeTrue();
});

test('unverified user can resend verification email and verify via signed url', function () {
    Notification::fake();

    $user = User::factory()->unverified()->create();

    $this->actingAs($user);

    Livewire::test(VerifyEmailPage::class)
        ->call('resendVerification')
        ->assertSet('verificationSent', true);

    Notification::assertSentTo($user, VerifyEmail::class);

    $verificationUrl = URL::temporarySignedRoute(
        'verification.verify',
        now()->addMinutes(30),
        [
            'id' => $user->id,
            'hash' => sha1($user->getEmailForVerification()),
        ],
    );

    $this->actingAs($user)
        ->get($verificationUrl)
        ->assertRedirect(route('student.dashboard'));

    expect($user->fresh()?->hasVerifiedEmail())->toBeTrue();
});

test('student can update profile details and change password', function () {
    Notification::fake();

    $user = User::factory()->create([
        'name' => 'Nome Antigo',
        'email' => 'antigo@devstream.test',
        'password' => Hash::make('senhaAtual123'),
    ]);

    $this->actingAs($user);

    Livewire::test(ProfilePage::class)
        ->set('name', 'Nome Atualizado')
        ->set('email', 'novoemail@devstream.test')
        ->call('updateProfile')
        ->assertHasNoErrors();

    $user->refresh();
    expect($user->name)->toBe('Nome Atualizado')
        ->and($user->email)->toBe('novoemail@devstream.test')
        ->and($user->hasVerifiedEmail())->toBeFalse();

    Notification::assertSentTo($user, VerifyEmail::class);

    Livewire::test(ProfilePage::class)
        ->set('current_password', 'senhaErrada')
        ->set('new_password', 'novaSenhaForte99')
        ->set('new_password_confirmation', 'novaSenhaForte99')
        ->call('updatePassword')
        ->assertHasErrors('current_password');

    Livewire::test(ProfilePage::class)
        ->set('current_password', 'senhaAtual123')
        ->set('new_password', 'novaSenhaForte99')
        ->set('new_password_confirmation', 'novaSenhaForte99')
        ->call('updatePassword')
        ->assertHasNoErrors();

    expect(Hash::check('novaSenhaForte99', $user->fresh()->password))->toBeTrue();
});
