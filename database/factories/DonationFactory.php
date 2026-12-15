<?php

namespace Database\Factories;

use App\Models\Donation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Donation>
 */
class DonationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'amount' => fake()->randomFloat(2, 5, 250),
            'type' => 'one_time',
            'payment_method' => 'ideal',
            'stripe_payment_intent_id' => 'pi_'.fake()->unique()->regexify('[A-Za-z0-9]{24}'),
            'donor_type' => 'personal',
            'created_at' => fake()->dateTimeBetween('-11 months', 'now'),
        ];
    }

    public function business(): static
    {
        return $this->state(fn (array $attributes) => [
            'donor_type' => 'business',
            'donor_company_name' => fake()->company(),
        ]);
    }
}
