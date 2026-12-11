<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Store policies')] #[Layout('layouts::shop')] class extends Component {
}; ?>

<div class="mx-auto max-w-3xl px-6 py-12 lg:px-8">
    <flux:heading size="xl" level="1">{{ __('LCM Solutions B2B Sales Terms') }}</flux:heading>

    <div class="mt-8 space-y-8 text-zinc-700 dark:text-zinc-300">
        <section>
            <flux:heading size="lg" level="2">{{ __('Pricing and payment') }}</flux:heading>
            <p class="mt-2 leading-relaxed">
                {{ __('Orders are billed at the prices shown at checkout or in the approved quote. Applicable sales tax will be added unless LCM Solutions has a valid tax exemption certificate on file. Payment is due at checkout unless LCM Solutions has approved separate payment terms in writing.') }}
            </p>
        </section>

        <section>
            <flux:heading size="lg" level="2">{{ __('Shipping') }}</flux:heading>
            <p class="mt-2 leading-relaxed">
                {{ __('LCM pricing includes free UPS Ground shipping. For expedited shipping, email') }}
                <a href="mailto:support@lcmsol.com" class="font-medium text-[#00868b] underline hover:text-[#007479]">support@lcmsol.com</a>
                {{ __('by noon Central Time on your requested ship date. A team member will contact you with available shipping options and pricing for your approval. Approved expedited shipping charges will be added to your invoice.') }}
            </p>
        </section>

        <section>
            <flux:heading size="lg" level="2">{{ __('Product inspection and 24-hour claims policy') }}</flux:heading>
            <p class="mt-2 leading-relaxed">
                {{ __('Please inspect your order upon receipt. Report visible damage, shortages, incorrect items, or other issues apparent during inspection to') }}
                <a href="mailto:support@lcmsol.com" class="font-medium text-[#00868b] underline hover:text-[#007479]">support@lcmsol.com</a>
                {{ __('within') }}
                <strong>{{ __('24 hours of receiving your order') }}</strong>.
                {{ __('Include your order number, a brief description of the issue, and photos if applicable.') }}
            </p>
            <p class="mt-3 leading-relaxed">
                {{ __('To the extent permitted by applicable law, customers are responsible for replacement costs for issues apparent during inspection that are reported after the 24-hour window. If you discover a defect that could not reasonably have been identified upon receipt, contact us promptly so we can review your claim.') }}
            </p>
        </section>

        <section>
            <flux:heading size="lg" level="2">{{ __('Returns and replacements') }}</flux:heading>
            <p class="mt-2 leading-relaxed">
                {{ __('Contact') }}
                <a href="mailto:support@lcmsol.com" class="font-medium text-[#00868b] underline hover:text-[#007479]">support@lcmsol.com</a>
                {{ __('for approval before returning any product. Our team will confirm the next steps for any approved return, replacement, or credit.') }}
            </p>
        </section>
    </div>
</div>
