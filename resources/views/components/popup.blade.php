@props(['id', 'title', 'closeAction', 'error' => null, 'returnFocus' => null])

<dialog
    {{ $attributes->merge(['class' => 'popup']) }}
    wire:ignore.self
    aria-labelledby="{{ $id }}-title"
    x-data="{
        previousFocus: null,
        init() {
            this.previousFocus = document.getElementById(@js($returnFocus)) ?? document.activeElement;
            this.$el.showModal();
        },
        destroy() {
            this.previousFocus?.focus();
        }
    }"
    x-on:cancel.prevent="$wire.{{ $closeAction }}()"
>
    <header class="popup__header">
        <h2 class="popup__title" id="{{ $id }}-title">{{ $title }}</h2>
        <x-button variant="alt" size="sm" wire:click="{{ $closeAction }}">Close</x-button>
    </header>
    <div class="popup__content">
        {{ $slot }}
        @if ($error)
            <p role="alert" class="form-error">{{ $error }}</p>
        @endif
    </div>
</dialog>
