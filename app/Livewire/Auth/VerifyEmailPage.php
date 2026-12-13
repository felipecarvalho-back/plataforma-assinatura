<?php

namespace App\Livewire\Auth;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.auth')]
#[Title('Verificar E-mail')]
class VerifyEmailPage extends Component
{
    public bool $verificationSent = false;

    public function mount(): void
    {
        $user = Auth::user();

        if ($user !== null && $user->hasVerifiedEmail()) {
            $this->redirectRoute('student.dashboard', navigate: false);
        }
    }

    public function resendVerification(): void
    {
        $user = Auth::user();

        if ($user === null) {
            abort(401);
        }

        if ($user->hasVerifiedEmail()) {
            $this->redirectRoute('student.dashboard', navigate: false);

            return;
        }

        $user->sendEmailVerificationNotification();
        $this->verificationSent = true;
    }

    public function render(): View
    {
        return view('livewire.auth.verify-email-page');
    }
}
