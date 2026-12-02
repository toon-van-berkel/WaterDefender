<div>
    <section class="w-80">
        <p>Login</p>
        <h1>Sign In</h1>
        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-4">
            @csrf
            <div>
                <label for="email">E-mail</label>
                <input class="border p-2" type="email" id="email" name="email" placeholder="E-mail" value="{{ old('email') }}" required>
            </div>
            <div>
                <label for="password">Password</label>
                <input class="border p-2" type="password" id="password" name="password" placeholder="Password" value="{{ old('password') }}" required>
            </div>
            <button class="bg-blue-500 text-white p-2 rounded" type="submit">Log in</button>
        </form>
    </section>
</div>
