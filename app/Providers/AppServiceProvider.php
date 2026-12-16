<?php

namespace App\Providers;

use App\Enums\Role;
use App\Models\User;
use App\Services\ActivityLogger;
use Carbon\CarbonImmutable;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->configureGates();

        Event::listen(Login::class, function (Login $event): void {
            if (! $event->user instanceof User) {
                return;
            }

            try {
                app(ActivityLogger::class)->log('auth.login', $event->user->getKey(), $event->user);
            } catch (\Throwable $exception) {
                report($exception);
            }
        });
        Event::listen(Logout::class, function (Logout $event): void {
            if (! $event->user instanceof User) {
                return;
            }

            try {
                app(ActivityLogger::class)->log('auth.logout', $event->user->getKey(), $event->user);
            } catch (\Throwable $exception) {
                report($exception);
            }
        });

        // Register a custom authentication provider that excludes guest accounts.
        Auth::provider('registered-users', function ($app, array $config) {
            return (new EloquentUserProvider(
                $app['hash'],
                $config['model'],
            ))->withQuery(
                // Guest users can receive donations but cannot authenticate
                // until they complete the account registration process.
                fn (Builder $query) => $query->where('is_guest', false)
            );
        });
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }

    protected function configureGates(): void
    {
        Gate::define('manage-support-roles', fn (User $user): bool => $user->roles === Role::Admin
        );

        Gate::define('access-support', fn (User $user): bool => in_array($user->roles, [Role::Support, Role::Admin], true)
        );

        Gate::define('view-donation-history', fn (User $user): bool => in_array($user->roles, [Role::Support, Role::Admin], true)
        );

    }
}
