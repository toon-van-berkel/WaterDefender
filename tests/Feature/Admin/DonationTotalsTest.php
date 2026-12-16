<?php

use App\Models\Donation;
use App\Models\User;

it('sums and formats all donations including deleted supporters', function (): void {
    $admin = User::factory()->admin()->create();
    $supporter = User::factory()->create();

    Donation::factory()->create(['user_id' => $supporter->id, 'amount' => 1000.00]);
    Donation::factory()->create(['amount' => 25.50]);
    Donation::factory()->create(['amount' => 110.00]);
    $supporter->delete();

    $this->actingAs($admin)
        ->get(route('admin.show'))
        ->assertOk()
        ->assertSee('€1,135.50');
});

it('shows €0.00 when there are no donations', function (): void {
    $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.show'))
        ->assertSee('€0.00');
});
