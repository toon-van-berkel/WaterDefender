<div
    x-data="successOverlay"
    x-on:auth-success.window="start($event.detail)"
    x-on:livewire:navigated.window="finish()"
    x-ref="dialog"
    x-show="open"
    x-transition:leave="auth-success--leaving"
    x-transition:leave-start="auth-success--leaving-start"
    x-transition:leave-end="auth-success--leaving-end"
    x-cloak
    class="auth-success"
    tabindex="-1"
    role="dialog"
    aria-modal="true"
    aria-labelledby="auth-success-heading"
    aria-describedby="auth-success-description"
>
    <div class="auth-success__backdrop" aria-hidden="true"></div>
    <section class="auth-success__panel">
        <div class="auth-success__check-wrap" aria-hidden="true">
            <span class="auth-success__pulse"></span>
            <span class="auth-success__confetti">
                @for ($particle = 1; $particle <= 16; $particle++)
                    <i></i>
                @endfor
            </span>
            <span class="auth-success__check">
                <x-icon name="check" size="28" />
            </span>
        </div>
        <div class="auth-success__content" x-ref="content" x-on:animationend="entranceFinished($event)">
            <h2 id="auth-success-heading" x-text="heading"></h2>
            <p id="auth-success-description" x-text="description"></p>
            <p class="auth-success__countdown" aria-live="polite">
                <span x-show="!navigating">Redirecting you to your page in <span x-text="seconds"></span>…</span>
                <span x-show="navigating">Preparing your page…</span>
            </p>
            <button
                x-ref="continue"
                type="button"
                class="main-button auth-success__continue"
                x-on:click="continueNavigation()"
                x-bind:disabled="navigating"
            >
                Continue now
            </button>
        </div>
    </section>
</div>
