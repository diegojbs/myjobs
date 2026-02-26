<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Platform>
 */
class PlatformFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $platforms = ['LinkedIn', 'Indeed', 'Computrabajo', 'GetonBoard', 'Glassdoor', 'InfoJobs'];
        
        return [
            'user_id' => User::factory(),
            'name' => fake()->randomElement($platforms),
            'url' => fake()->url(),
            'platform_username' => fake()->userName(),
            'platform_password' => fake()->password(),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
