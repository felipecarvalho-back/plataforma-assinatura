<?php

namespace App\Livewire\Auth;

use App\Enums\UserRole;
use App\Models\Plan;
use App\Models\User;
use App\Notifications\WelcomeStudentNotification;
use Illuminate\Auth\Events\Registered;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.auth')]
#[Title('Criar Conta')]
class RegisterPage extends Component
{
    #[Url(except: '')]
    public string $plan = '';

    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => UserRole::Student,
        ]);

        event(new Registered($user));
        $user->notify(new WelcomeStudentNotification);

        Auth::login($user);
        session()->regenerate();

        if ($this->plan !== '') {
            $selectedPlan = Plan::query()->active()->where('slug', $this->plan)->first();

            if ($selectedPlan !== null) {
                $this->redirectRoute('subscriptions.checkout', $selectedPlan, navigate: false);

                return;
            }
        }

        $this->redirectRoute('student.dashboard', navigate: false);
    }

    public function render(): View
    {
        return view('livewire.auth.register-page');
    }
}
