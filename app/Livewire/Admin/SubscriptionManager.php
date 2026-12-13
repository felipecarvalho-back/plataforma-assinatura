<?php

namespace App\Livewire\Admin;

use App\Enums\SubscriptionStatus;
use App\Models\Subscription;
use App\Services\Subscriptions\SubscriptionService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Admin — Assinaturas')]
class SubscriptionManager extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $status = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    public function cancelRenewal(int $subscriptionId, SubscriptionService $service): void
    {
        $subscription = Subscription::query()->findOrFail($subscriptionId);

        if ($subscription->status !== SubscriptionStatus::Active) {
            return;
        }

        $service->cancel($subscription);
        session()->flash('success', 'Renovação cancelada com sucesso.');
    }

    public function revokeNow(int $subscriptionId, SubscriptionService $service): void
    {
        $subscription = Subscription::query()->findOrFail($subscriptionId);

        $service->expireNow($subscription);
        session()->flash('success', 'Assinatura encerrada e revogada imediatamente.');
    }

    public function render(): View
    {
        $subscriptions = Subscription::query()
            ->with(['user', 'plan'])
            ->when($this->status !== '', fn ($query) => $query->where('status', $this->status))
            ->when($this->search !== '', function ($query): void {
                $term = '%'.$this->search.'%';
                $query->where(function ($sub) use ($term): void {
                    $sub->where('gateway_reference', 'like', $term)
                        ->orWhereHas('user', function ($userQuery) use ($term): void {
                            $userQuery->where('name', 'like', $term)
                                ->orWhere('email', 'like', $term);
                        });
                });
            })
            ->orderByDesc('id')
            ->paginate(15);

        return view('livewire.admin.subscription-manager', [
            'subscriptions' => $subscriptions,
            'statuses' => SubscriptionStatus::cases(),
        ]);
    }
}
