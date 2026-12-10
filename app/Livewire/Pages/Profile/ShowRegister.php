<?php

namespace App\Livewire\Pages\Profile;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Http\Controllers\RegisteredUserController;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app'), Title('Register')]
class ShowRegister extends Component
{
    public string $email = '';

    public string $password = '';

    public function mount(): void
    {
        $email = old('email');
        $this->email = is_string($email) ? $email : '';
    }

    public function register(): mixed
    {
        request()->headers->set('Accept', 'application/json');
        $request = Request::createFrom(request());
        $request->replace([
            'email' => $this->email,
            'password' => $this->password,
        ]);
        $request->headers->set('Accept', 'application/json');

        try {
            app(RegisteredUserController::class)->store(
                $request,
                app(CreatesNewUsers::class),
            );
        } catch (ValidationException $exception) {
            $this->password = '';
            $this->setErrorBag($exception->errors());

            return null;
        }

        $this->password = '';
        $destination = session()->pull('url.intended', Fortify::redirects('register'));
        $user = Auth::user();
        $name = trim((string) $user?->name);
        $firstName = Str::before($name, ' ');
        $heading = $firstName !== '' ? "Welcome, {$firstName}!" : 'Welcome!';

        $this->dispatch(
            'auth-success',
            heading: $heading,
            description: 'Your account has been created successfully.',
            destination: url($destination),
        );

        return null;
    }

    public function render(): View
    {
        return view('pages.user.register');
    }
}
