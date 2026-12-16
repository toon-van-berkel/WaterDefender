<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\Role;
use App\Services\ActivityLogger;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $first_name
 * @property string|null $last_name
 * @property string|null $country
 * @property string|null $donor_type
 * @property string|null $company_name
 * @property string|null $residential_address
 * @property string|null $residential_postal_code
 * @property string|null $place_of_residence
 * @property string|null $billing_address
 * @property string|null $billing_postal_code
 * @property string|null $billing_city
 * @property Carbon|null $email_verified_at
 * @property string|null $password
 * @property string|null $remember_token
 * @property Role $roles
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
#[Fillable(['name', 'first_name', 'last_name', 'email', 'password', 'roles', 'is_guest'])]
#[Hidden(['password', 'remember_token', 'guest_activation_token_hash'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    protected static function booted(): void
    {
        static::created(function (User $user): void {
            try {
                if ($user->is_guest) {
                    app(ActivityLogger::class)->log('user.guest_created', null, $user, 'user.guest_created:'.$user->getKey());

                    return;
                }

                app(ActivityLogger::class)->log('user.created', $user->getKey(), $user, 'user.created:'.$user->getKey());
            } catch (\Throwable $exception) {
                report($exception);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_guest' => 'boolean',
            'roles' => Role::class,
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        $initials = Str::initials($this->name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1).Str::substr($initials, -1)
            : $initials;
    }

    /** @return HasMany<Message, $this> */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    /**
     * @return HasMany<Donation, $this>
     */
    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    /**
     * @return HasMany<RecurringDonation, $this>
     */
    public function recurringDonations(): HasMany
    {
        return $this->hasMany(RecurringDonation::class);
    }

    public function hasRole(int $roleId): bool
    {
        return $this->roles->value === $roleId;
    }

    public function hasRoleOrHigher(int $roleId): bool
    {
        return $this->roles->value >= $roleId;
    }

    /** @return HasMany<ActivityLog, $this> */
    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    /** @return HasMany<EmailLog, $this> */
    public function emailLogs(): HasMany
    {
        return $this->hasMany(EmailLog::class);
    }
}
