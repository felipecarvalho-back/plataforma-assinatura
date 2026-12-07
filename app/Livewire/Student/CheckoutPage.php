<?php

namespace App\Livewire\Student;

use App\Models\Plan;
use App\Services\Subscriptions\SubscriptionService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Checkout da Assinatura')]
class CheckoutPage extends Component
{
    public Plan $plan;

    public string $paymentMethod = 'pix';

    public string $cardHolder = '';

    public function mount(Plan $plan): void
    {
        if (! $plan->is_active) {
            abort(404);
        }

        $this->plan = $plan;
    }

    public function subscribe(SubscriptionService $service): void
    {
        $user = Auth::user();

        if ($user === null) {
            abort(401);
        }

        $this->validate([
            'paymentMethod' => ['required', 'string', Rule::in(['pix', 'credit_card', 'boleto'])],
            'cardHolder' => [
                Rule::requiredIf($this->paymentMethod === 'credit_card'),
                'nullable',
                'string',
                'max:120',
            ],
        ]);

        $service->subscribe($user, $this->plan);

        session()->flash('success', "Assinatura do plano {$this->plan->name} ativada com sucesso!");

        $this->redirectRoute('student.subscription', navigate: false);
    }

    public function render(): View
    {
        return view('livewire.student.checkout-page');
    }
}
