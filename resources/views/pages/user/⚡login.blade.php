<style>
    body{
        color: #003755;
    }
</style>

<div class="flex justify-end items-center h-screen">
    <section class="w-2/5 h-2/3 p-9 m-20 border bg-white rounded-4xl shadow-lg">
        <h1 class="text-5xl font-bold mb-10">Sign in</h1>
        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-8">
            @csrf
            <div class="flex flex-col">
                <label class="font-bold" for="email">E-mail</label>
                <input class="border p-3" type="email" id="email" name="email" placeholder="E-mail" value="{{ old('email') }}" required>
            </div>
            <div class="flex flex-col">
                <label class="font-bold" for="password">Password</label>
                <input class="border p-3" type="password" id="password" name="password" placeholder="Password" value="{{ old('password') }}" required>
            </div>
            <div>
                <label class="flex items-center gap-2" for="remember">
                    <input type="checkbox" id="remember" name="remember">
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
