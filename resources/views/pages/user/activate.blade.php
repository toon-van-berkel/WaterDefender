<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="referrer" content="no-referrer">

    <title>Activate account | WaterDefender</title>
</head>
<body>
    <main>
        <h1>Activate your account</h1>

        <p>Choose a password to activate your WaterDefender account.</p>

        {{-- Preserve the signed URL to verify the activation request. --}}
        <form method="POST" action="{{ request()->fullUrl() }}">
            @csrf

            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                autocomplete="new-password"
                required
            >

            @error('password')
                <p role="alert">{{ $message }}</p>
            @enderror

            <label for="password_confirmation">Confirm password</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                autocomplete="new-password"
                required
            >

            <button type="submit">Activate account</button>
        </form>
    </main>
</body>
</html>