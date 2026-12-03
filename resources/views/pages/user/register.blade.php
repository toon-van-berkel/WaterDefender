<style>
    body {
        color: #003755;
    }
    section {
        corner-shape: squircle;
        border-radius: 80px;
    }
    ::view-transition-old(livewire-navigate),
    ::view-transition-new(livewire-navigate) {
        animation-duration: 600ms;
    }
    ::view-transition-group(auth-card) {
        animation-duration: 650ms;
        animation-timing-function:
            cubic-bezier(0.22, 1, 0.36, 1);
    }
</style>
<div class="flex h-screen items-center justify-start bg-[url('/public/background-profile.jpg')] bg-cover bg-no-repeat" wire:transition.navigate>
    <section class="m-20 h-2/3 w-2/5 bg-white p-9 shadow-lg" wire:transition.navigate="auth-card">
        <h1 class="mb-10 text-5xl font-bold">Make Account</h1>
        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-8">
            @csrf
            <div class="flex flex-col gap-2">
                <label class="font-bold" for="email">E-mail</label>
                <input
                    class="rounded-lg border p-3"
                    type="email"
                    id="email"
                    name="email"
                    placeholder="E-mail"
                    value="{{ old('email') }}"
                    required
                />
            </div>
            <div class="flex flex-col gap-2">
                <label class="font-bold" for="password">Password</label>
                <input
                    class="rounded-lg border p-3"
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Password"
                    value=""
                    required
                />
            </div>
            <div class="flex flex-col gap-2">
                <label class="font-bold" for="password_confirmation">Confirm Password</label>
                <input
                    class="rounded-lg border p-3"
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Confirm Password"
                    value=""
                    required
                />
            </div>
            <div class="flex w-full flex-col gap-4">
                <button class="w-full rounded bg-cyan-500 p-4 text-white hover:bg-cyan-600" type="submit">
                    Register
                </button>
                <a href="{{ route('login.show') }}" class="text-blue-950 hover:underline" wire:navigate>
                    Already have an account?</a>
            </div>
        </form>
    </section>
</div>
