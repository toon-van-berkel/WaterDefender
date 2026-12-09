<?php

namespace App\Livewire\Pages\Profile;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;
use Laravel\Fortify\Http\Requests\LoginRequest;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app'), Title('Login')]
class ShowLogin extends Component
{
    public string $email = '';

    public string $password = '';

    public bool $remember = false;

    public function mount(): void
    {
        $email = old('email');
        $this->email = is_string($email) ? $email : '';
    }

    public function login(): mixed
    {
        $this->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        request()->headers->set('Accept', 'application/json');
        $request = LoginRequest::createFrom(request());
        $request->replace([
            'email' => $this->email,
            'password' => $this->password,
            'remember' => $this->remember,
        ]);
        $request->headers->set('Accept', 'application/json');

        try {
            app(AuthenticatedSessionController::class)->store($request);
        } catch (ValidationException $exception) {
            $this->password = '';
            $this->setErrorBag($exception->errors());

            return null;
        }

        $this->password = '';
        $destination = session()->pull('url.intended', Fortify::redirects('login'));
        $user = Auth::user();
        $name = trim((string) $user?->name);
        $firstName = Str::before($name, ' ');
        $heading = $firstName !== '' ? "Welcome back, {$firstName}!" : 'Welcome back!';

        $this->dispatch(
            'auth-success',
            heading: $heading,
            description: 'You have successfully logged in.',
            destination: url($destination),
        );

        return null;
    }

    public function render(): View
    {
        return view('pages.user.login');
    }
}
