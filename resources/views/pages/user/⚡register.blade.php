<style>
    body{
        color: #003755;
    }
    section {
        corner-shape: squircle;
        border-radius: 80px;
    }
</style>
<div class="flex justify-start items-center h-screen bg-[url('/public/background-profile.jpg')] bg-cover bg-no-repeat">
    <section class="w-2/5 h-2/3 p-9 m-20 bg-white shadow-lg">
        <h1 class="text-5xl font-bold mb-10">Make Account</h1>
        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-8">
            @csrf
            <div class="flex flex-col gap-2">
                <label class="font-bold" for="email">E-mail</label>
                <input class="border p-3 rounded-lg" type="email" id="email" name="email" placeholder="E-mail" value="{{ old('email') }}" required>
            </div>
            <div class="flex flex-col gap-2">
                <label class="font-bold" for="password">Password</label>
                <input class="border p-3 rounded-lg" type="password" id="password" name="password" placeholder="Password" value="{{ old('password') }}" required>
            </div>
            <div class="flex flex-col gap-2">
                <label class="font-bold" for="password_confirmation">Confirm Password</label>
                <input class="border p-3 rounded-lg" type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm Password" value="{{ old('password_confirmation') }}" required>
            </div>
            <div class="flex flex-col gap-4 w-full">
                <button class="bg-cyan-500 text-white p-4 rounded w-full hover:bg-cyan-600" type="submit">Register</button>
                <a href="{{ route('login.show') }}" class=" text-blue-950 hover:underline">Already have an account?</a>
            </div>
        </form>
    </section>
</div>
