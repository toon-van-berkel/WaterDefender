@props(['name', 'label', 'options', 'placeholder' => null, 'disabled' => false])

<div
    class="dropdown"
    data-required="{{ $attributes->has('required') ? 'true' : 'false' }}"
    x-data="{
        open: false,
        field: @js($name),
        active: 0,
        options: {{ Illuminate\Support\Js::from(collect($options)->map(fn ($label, $value) => ['value' => (string) $value, 'label' => $label])->values()) }},
        select(index) { this.active = index; this.$wire.$set(this.field, this.options[index]?.value, false); this.open = false; this.$refs.trigger.focus(); },
        move(direction) { this.active = (this.active + direction + this.options.length) % this.options.length; },
    }"
    @keydown.escape.stop="open = false"
    @click.outside="open = false"
>
    <input type="hidden" name="{{ $name }}" {{ $attributes->whereStartsWith('wire:model') }} />
    <button
        x-ref="trigger"
        class="dropdown__trigger form-control"
        type="button"
        aria-haspopup="listbox"
        aria-expanded="false"
        :aria-expanded="open.toString()"
        :disabled="{{ $disabled ? 'true' : 'false' }}"
        @click="open = !open"
        @keydown.arrow-down.prevent="
            if (open) {
                move(1);
            } else {
                open = true;
            }
        "
        @keydown.arrow-up.prevent="
            if (open) {
                move(-1);
            } else {
                open = true;
            }
        "
        @keydown.enter.prevent="
            if (open) {
                select(active);
            } else {
                open = true;
            }
        "
        @keydown.space.prevent="
            if (open) {
                select(active);
            } else {
                open = true;
            }
        "
        @keydown="
            if (open && $event.key.length === 1) {
                const i = options.findIndex((option) =>
                    option.label.toLowerCase().startsWith($event.key.toLowerCase()),
                );
                if (i >= 0) {
                    active = i;
                }
            }
        "
    >
        <span
            x-text="options.find(option => option.value === $wire.$get(field))?.label || @js($placeholder ?? 'Select '.$label)"
        ></span>
        <x-icon name="arrow-right" size="18" />
    </button>
    <div class="dropdown__menu-viewport">
        <div
            class="dropdown__menu"
            x-show="open"
            x-transition:enter="dropdown__menu--enter"
            x-transition:enter-start="dropdown__menu--enter-start"
            x-transition:enter-end="dropdown__menu--enter-end"
            x-transition:leave="dropdown__menu--leave"
            x-transition:leave-start="dropdown__menu--leave-start"
            x-transition:leave-end="dropdown__menu--leave-end"
            x-cloak
        >
            <ul role="listbox" aria-label="{{ $label }}">
                <template x-for="(option, index) in options" :key="option.value">
                    <li
                        role="option"
                        tabindex="-1"
                        :aria-selected="(option.value === $wire.$get(field)).toString()"
                        :class="{ 'dropdown__option--selected': option.value === $wire.$get(field) }"
                        @mouseenter="active = index"
                        @click="select(index)"
                    >
                        <span x-text="option.label"></span><x-icon name="check" size="18" />
                    </li>
                </template>
            </ul>
        </div>
    </div>
</div>
