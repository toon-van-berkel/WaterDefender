<?php

namespace App\Livewire\Pages\Profile;

use App\Models\User;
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
use Symfony\Component\HttpFoundation\InputBag;

#[Layout('layouts.app'), Title('Register')]
class ShowRegister extends Component
{
    public string $firstName = '';

    public string $lastName = '';

    public string $email = '';

    public string $password = '';

    public function mount(): void
    {
        $email = old('email');
        $this->email = is_string($email) ? $email : '';
    }

    public function register(): mixed
    {
        $request = Request::createFrom(request());
        $request->headers->set('Accept', 'application/json');
        // Do not mutate the original Livewire request's JSON input bag.
        $request->setJson(new InputBag);
        $request->replace([
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'email' => Str::lower(trim($this->email)),
            'password' => $this->password,
        ]);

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
        $user = Auth::guard('web')->user();

        // The success overlay is only for a genuinely authenticated account.
        if (! $user instanceof User || $user->is_guest) {
            $this->addError('email', 'Your account could not be signed in. Please log in to continue.');

            return null;
        }

        $destination = session()->pull('url.intended', Fortify::redirects('register'));
        $this->dispatch(
            'auth-success',
            heading: 'Welcome!',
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
