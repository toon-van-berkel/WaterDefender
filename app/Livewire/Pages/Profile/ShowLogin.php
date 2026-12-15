<?php

namespace App\Livewire\Pages\Profile;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;
use Laravel\Fortify\Http\Requests\LoginRequest;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Symfony\Component\HttpFoundation\InputBag;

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
        $this->email = Str::lower(trim($this->email));
        $this->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        // Direct controller calls do not run Fortify's route-level login limiter.
        $key = 'livewire-login:'.hash('sha256', $this->email.'|'.request()->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->password = '';
            $this->addError('email', 'Too many login attempts. Please try again later.');

            return null;
        }

        RateLimiter::hit($key, 60);

        request()->headers->set('Accept', 'application/json');

        $request = LoginRequest::createFrom(request());
        $request->headers->set('Accept', 'application/json');
        $request->setJson(new InputBag);
        $request->replace([
            'email' => $this->email,
            'password' => $this->password,
            'remember' => $this->remember,
        ]);

        try {
            app(AuthenticatedSessionController::class)->store($request);
        } catch (ValidationException $exception) {
            $this->password = '';
            $this->setErrorBag($exception->errors());

            return null;
        }

        $this->password = '';
        $user = Auth::guard('web')->user();

        if (! $user instanceof User || $user->is_guest) {
            // Fortify can return before authentication when a second factor is required.
            if (session()->has('login.id') && Route::has('two-factor.login')) {
                return redirect()->route('two-factor.login');
            }

            $this->addError('email', 'Unable to establish your login session. Please try again.');

            return null;
        }

        RateLimiter::clear($key);
        $destination = session()->pull('url.intended', Fortify::redirects('login'));
        $firstName = Str::before(trim((string) $user->name), ' ');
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
