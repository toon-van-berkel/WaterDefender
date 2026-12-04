<style>
    body {
        color: #003755;
    }
    section {
        corner-shape: squircle;
        border-radius: 80px;
    }
    ::view-transition-group(auth-card) {
        animation-duration: 1200ms;
        animation-timing-function:
            cubic-bezier(0.22, 1, 0.36, 1);
    }
</style>

<div class="flex h-screen items-center justify-end bg-[url('/public/background-profile.jpg')] bg-cover bg-no-repeat" wire:transition.navigate>
    <section class=" h-2/3 w-2/5 bg-white p-11 m-4 shadow-lg" wire:transition.navigate="auth-card">
        <h1 class="text-5xl font-bold">Welcome back</h1>
        <p class="mb-10 ">Log in to your account</p>
        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-8">
            @csrf
            <div class="flex flex-col gap-2">
                <label class="font-bold" for="email">E-mail</label>
                <input
                    class="rounded-lg border p-3"
                    type="email"
                    id="email"
                    name="email"
                    placeholder="name@example.com"
                    value="{{ old('email') }}"
                    required
                />
            </div>
            <div class="flex flex-col gap-2">
                <div class="flex flex-row justify-between">
                    <label class="font-bold" for="password">Password</label>
                    <a href="{{ route('password.request') }}" class="text-cyan-500 hover:underline"
                    >Forgot your password?</a
                    >
                </div>
                <input
                    class="rounded-lg border p-3"
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    value=""
                    required
                />
            </div>
            <div>
                <label class="flex items-center gap-2" for="remember">
                    <input type="checkbox" id="remember" name="remember" class="accent-blue-950" />Remember me
                </label>
            </div>
            <div class="flex w-full flex-col gap-4">
                <button class="w-full font-bold rounded-lg bg-cyan-500 p-4 text-white hover:bg-cyan-600" type="submit">
                    Log in
                </button>
                <a href="{{ route('register.show') }}" class="text-blue-950 hover:underline" wire:navigate
                    >Don't have an account yet? <span class="font-semibold text-cyan-500">Register</span></a
                >
            </div>
        </form>
    </section>
</div>
