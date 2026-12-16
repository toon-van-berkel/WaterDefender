<?php

beforeEach(function (): void {
    $this->withoutVite();
});

it('shows the original euro presets with their calculated impact descriptions', function (): void {
    $response = $this->get(route('donations.create'));

    $response->assertOk()
        ->assertSee('€10')
        ->assertSee('€25')
        ->assertSee('€50')
        ->assertSee('Equivalent to approximately 530 plastic bottles removed from the ocean.')
        ->assertSee('Equivalent to approximately 1,325 plastic bottles removed from the ocean.')
        ->assertSee('Equivalent to approximately 2,650 plastic bottles removed from the ocean.');
});
