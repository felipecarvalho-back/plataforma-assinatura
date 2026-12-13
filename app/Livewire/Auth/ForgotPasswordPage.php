<?php

namespace App\Livewire\Auth;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.auth')]
#[Title('Recuperar Senha')]
class ForgotPasswordPage extends Component
{
    public string $email = '';

    public ?string $statusMessage = null;

    public function sendResetLink(): void
    {
        $validated = $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        $throttleKey = 'forgot-password:'.Str::lower($validated['email']).'|'.request()->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'email' => "Aguarde {$seconds} segundos antes de solicitar um novo link.",
            ]);
        }

        RateLimiter::hit($throttleKey, 60);

        Password::broker()->sendResetLink([
            'email' => $validated['email'],
        ]);

        $this->statusMessage = 'Se o e-mail estiver cadastrado, enviamos um link seguro para redefinição de senha.';
    }

    public function render(): View
    {
        return view('livewire.auth.forgot-password-page');
    }
}
