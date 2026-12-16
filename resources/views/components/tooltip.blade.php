@props(['id', 'text'])

<span
    class="tooltip"
    x-data="{
        open: false,
        show() {
            this.open = true;
            this.$dispatch('tooltip-opened', this.$el);
        },
    }"
    x-on:pointerenter="if ($event.pointerType === 'mouse') show();"
    x-on:pointerleave="if ($event.pointerType === 'mouse') open = false;"
    x-on:pointerdown="if ($event.pointerType === 'touch') show();"
    x-on:focusin="show()"
    x-on:focusout="open = false"
    x-on:keydown.escape="open = false"
    x-on:click.outside="open = false"
    x-on:tooltip-opened.window="if ($event.detail !== $el) open = false;"
>
    {{ $slot }}
    <span id="{{ $id }}" class="tooltip__content" role="tooltip" x-show="open" x-cloak>{{ $text }}</span>
</span>
