<style>
    body{
        color: #003755;
    }
    section {
        corner-shape: squircle;
        border-radius: 80px;
    }
</style>

<div class="flex justify-end items-center h-screen bg-[url('/public/background-profile.jpg')] bg-cover bg-no-repeat">
    <section class="w-2/5 h-2/3 p-9 m-20 bg-white shadow-lg">
        <h1 class="text-5xl font-bold mb-10">Sign in</h1>
        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-8">
            @csrf
            <div class="flex flex-col gap-2">
                <label class="font-bold" for="email">E-mail</label>
                <input class="border p-3 rounded-lg" type="email" id="email" name="email" placeholder="E-mail" value="{{ old('email') }}" required>
            </div>
            <div class="flex flex-col gap-2">
                <label class="font-bold" for="password">Password</label>
                <input class="border p-3 rounded-lg" type="password" id="password" name="password" placeholder="Password" value="{{ old('password') }}" required>
            </div>
            <div>
                <label class="flex items-center gap-2" for="remember">
                    <input type="checkbox" id="remember" name="remember" class="accent-blue-950">
                    Remember me
                </label>
            </div>
            <div class="flex flex-col gap-4 w-full">
                <button class="bg-cyan-500 text-white p-4 rounded w-full hover:bg-cyan-600" type="submit">Log in</button>
                <a href="{{ route('password.request') }}" class=" text-blue-950 hover:underline">Forgot your password?</a>
                <a href="{{ route('register.show') }}" class=" text-blue-950 hover:underline">Don't have an account yet?</a>
            </div>
        </form>
    </section>
</div>
