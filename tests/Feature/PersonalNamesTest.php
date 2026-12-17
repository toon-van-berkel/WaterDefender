<?php

use App\Actions\Fortify\CreateNewUser;
use App\Livewire\UserDirectory;
use App\Models\User;
use App\Support\PersonalNames;
use Illuminate\Support\Facades\Validator;
use Livewire\Livewire;

it('requires nonblank personal names and accepts international names', function (string $name, bool $valid): void {
    expect(Validator::make(['name' => $name], ['name' => PersonalNames::rules()])->passes())->toBe($valid);
})->with([
    'empty' => ['', false],
    'spaces' => [" \t ", false],
    'unicode whitespace' => ["\u{00a0}", false],
    'international' => ['María José', true],
    'punctuation' => ['O’Connor-Smith', true],
]);

it('registers with both personal names', function (): void {
    $user = app(CreateNewUser::class)->create([
        'first_name' => 'Jane',
        'last_name' => 'Doe',
        'email' => 'names@example.test',
        'password' => 'StrongPassword123!',
    ]);

    expect($user->first_name)->toBe('Jane')
        ->and($user->last_name)->toBe('Doe')
        ->and($user->name)->toBe('Jane Doe');
});

it('lets administrators create and edit names with authorization', function (): void {
    $admin = User::factory()->admin()->create();
    $page = Livewire::actingAs($admin)->test(UserDirectory::class, ['manage' => true])
        ->call('editAccount')
        ->set('accountFirstName', ' ')
        ->set('accountLastName', 'Doe')
        ->set('accountEmail', 'created@example.test')
        ->set('accountPassword', 'StrongPassword123!')
        ->set('accountPasswordConfirmation', 'StrongPassword123!')
        ->call('saveAccount')
        ->assertHasErrors(['accountFirstName']);
    $page->set('accountFirstName', 'Jane')->call('saveAccount')->assertHasNoErrors();
    expect(User::query()->where('email', 'created@example.test')->firstOrFail()->name)->toBe('Jane Doe');

    $user = User::factory()->create();
    Livewire::actingAs($admin)->test(UserDirectory::class, ['manage' => true])
        ->call('editAccount', $user->id)
        ->set('accountFirstName', 'Renée')
        ->set('accountLastName', 'O’Connor')
        ->call('saveAccount')
        ->assertHasNoErrors();
    expect($user->refresh()->name)->toBe('Renée O’Connor');
});
