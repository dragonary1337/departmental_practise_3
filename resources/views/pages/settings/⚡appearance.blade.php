<?php

use Livewire\Component;
use Livewire\Attributes\Title;

new #[Title('Appearance settings')] class extends Component {
    //
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <flux:heading level="2" class="sr-only">{{ __('Appearance settings') }}</flux:heading>

    <x-pages::settings.layout :heading="__('Appearance')" :subheading="__('Update the appearance settings for your account')">
        <div class="flex items-center gap-2 text-sm text-zinc-700">
            <flux:icon name="sun" class="size-5" />
            <span>{{ __('Light mode') }}</span>
        </div>
    </x-pages::settings.layout>
</section>
