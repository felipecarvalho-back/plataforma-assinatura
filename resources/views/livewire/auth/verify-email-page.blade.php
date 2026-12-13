<div class="flex flex-col gap-gutter-lg">
    <section class="bg-surface-container-lowest border border-on-surface rounded-sm p-gutter-xl flex flex-col gap-gutter-lg">
        <div class="flex flex-col gap-gutter-xs border-b border-border-subtle pb-gutter-md">
            <span class="font-mono text-label-sm text-primary uppercase">Confirmação de Conta</span>
            <h1 class="font-headline text-headline-lg text-on-surface">Verifique seu endereço de e-mail</h1>
            <p class="font-body text-body-md text-on-surface-variant">
                Enviamos um link de confirmação para <strong>{{ auth()->user()?->email }}</strong>. Caso não tenha recebido, solicite um novo envio abaixo.
            </p>
        </div>

        @if ($verificationSent)
            <div role="status" class="px-gutter-md py-3 bg-success-container text-on-success-container border border-success rounded-none font-body text-body-sm flex items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">mark_email_read</span>
                <span>Um novo link de verificação foi enviado para o seu e-mail.</span>
            </div>
        @endif

        <div class="flex flex-col gap-gutter-sm">
            <button type="button"
                    wire:click="resendVerification"
                    class="w-full inline-flex items-center justify-center px-gutter-lg py-3 bg-primary text-on-primary rounded-none border border-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change cursor-pointer">
                <span wire:loading.remove wire:target="resendVerification">Reenviar e-mail de verificação</span>
                <span wire:loading wire:target="resendVerification">Enviando...</span>
            </button>

            <a href="{{ route('student.dashboard') }}"
               class="w-full inline-flex items-center justify-center px-gutter-lg py-2.5 bg-surface-container-lowest text-on-surface rounded-none border border-on-surface font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change">
                Ir para o meu painel
            </a>
        </div>
    </section>
</div>
