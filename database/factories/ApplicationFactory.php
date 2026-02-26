<?php

namespace Database\Factories;

use App\Enums\ApplicationStatus;
use App\Models\Platform;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application>
 */
class ApplicationFactory extends Factory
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
            'platform_id' => Platform::factory(),
            'position_title' => fake()->jobTitle(),
            'company_name' => fake()->company(),
            'application_date' => fake()->dateTimeBetween('-3 months', 'now'),
            'status' => fake()->randomElement(ApplicationStatus::cases()),
            'next_follow_up_at' => fake()->optional()->dateTimeBetween('now', '+1 month'),
            'job_url' => fake()->url(),
            'salary_offered' => fake()->optional()->randomFloat(2, 2000000, 15000000),
            'currency' => 'COP',
            'is_remote' => fake()->boolean(40),
            'contact_name' => fake()->optional()->name(),
            'contact_email' => fake()->optional()->email(),
            'notes' => fake()->optional()->paragraph(),
        ];
    }

    /**
     * Indicate that the application is in draft status.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ApplicationStatus::DRAFT,
        ]);
    }

    /**
     * Indicate that the application has been applied.
     */
    public function applied(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ApplicationStatus::APPLIED,
        ]);
    }

    /**
     * Indicate that the application is remote.
     */
    public function remote(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_remote' => true,
        ]);
    }
}
