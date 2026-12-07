<?php

namespace App\Livewire\Pages;

use App\Models\Plan;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Planos de Assinatura')]
class PricingPage extends Component
{
    public function render(): View
    {
        $plans = Plan::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('price_cents')
            ->get();

        $activeSubscription = Auth::user()?->activeSubscription();

        return view('livewire.pages.pricing-page', [
            'plans' => $plans,
            'activeSubscription' => $activeSubscription,
        ]);
    }
}
