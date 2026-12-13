<?php

namespace App\Livewire\Pages;

use App\Models\Certificate;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class CertificateVerifyPage extends Component
{
    public Certificate $certificate;

    public function mount(string $code): void
    {
        $this->certificate = Certificate::query()
            ->with(['user', 'course.category'])
            ->where('code', $code)
            ->firstOrFail();
    }

    public function render(): View
    {
        return view('livewire.pages.certificate-verify-page')
            ->title('Certificado '.$this->certificate->code);
    }
}
