@props([
    'title',
    'message',
    'action',
    'confirmLabel' => 'Confirm',
    'cancelLabel' => 'Cancel',
    'variant' => 'normal',
    'triggerVariant' => 'alt',
    'size' => 'md',
])

<div x-data x-id="['confirmation-title', 'confirmation-message']" {{ $attributes }}>
    <x-button
        :variant="$triggerVariant"
        :size="$size"
        wire:loading.attr="disabled"
        wire:target="{{ $action }}"
        x-on:click="$refs.dialog.showModal()"
    >
        {{ $slot }}
    </x-button>

    <dialog
        x-ref="dialog"
        class="confirmation-modal"
        :aria-labelledby="$id('confirmation-title')"
        :aria-describedby="$id('confirmation-message')"
    >
        <h2 class="confirmation-modal__title" :id="$id('confirmation-title')">{{ $title }}</h2>
        <p :id="$id('confirmation-message')">{{ $message }}</p>
        <div class="confirmation-modal__actions">
            <x-button variant="alt" autofocus x-on:click="$refs.dialog.close()">{{ $cancelLabel }}</x-button>
            <x-button
                :variant="$variant === 'destructive' ? 'danger' : 'main'"
                wire:click="{{ $action }}"
                wire:loading.attr="disabled"
                wire:target="{{ $action }}"
                x-on:click="$refs.dialog.close()"
                >{{ $confirmLabel }}</x-button
            >
        </div>
    </dialog>
</div>
