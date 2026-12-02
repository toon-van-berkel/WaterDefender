<div>
    <section>
        <p>Register</p>
        <h1>Make Account</h1>
        <form method="POST" action="{{ route('register.store') }}">
            <div>
                <label for="email">E-mail</label>
                <input class="border p-2" type="email" id="email" name="email" placeholder="E-mail" required>
            </div>
            <div>
                <label for="password">Password</label>
                <input class="border p-2" type="password" id="password" name="password" placeholder="Password" required>
            </div>
            <div>
                <label for="password_confirmation">Confirm Password</label>
                <input class="border p-2" type="password" id="password_confirmation" name="password_confirmation"
                       placeholder="Confirm Password" required>
            </div>
            <button class="bg-blue-500 text-white p-2 rounded" type="submit">Register</button>
        </form>
    </section>
</div>
