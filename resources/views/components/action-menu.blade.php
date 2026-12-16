@props(['id', 'label' => 'Actions'])

<div class="action-menu">
    <x-button variant="alt" size="sm" :id="$id . '-trigger'" :popovertarget="$id" :aria-label="$label">
        Actions <x-icon name="chevron-down" size="16" />
    </x-button>
    <div id="{{ $id }}" class="action-menu__panel" popover="auto" role="group" aria-label="{{ $label }}">
        {{ $slot }}
    </div>
</div>
