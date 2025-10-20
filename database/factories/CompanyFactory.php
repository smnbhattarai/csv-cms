<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Company>
 */
final class CompanyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'company_name' => fake()->company(),
            'email' => random_int(0, 1) !== 0 ? fake()->email() : fake()->companyEmail(),
            'phone_number' => fake()->phoneNumber(),
            'repeat_count' => random_int(1, 15) !== 10 ? 0 : random_int(1, 6),
        ];
    }
}
