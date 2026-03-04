<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Role;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
        public function definition(): array
        {
        // Definimos el rol
        $role = Role::where('name', 'visitant')->first();

        // Cacheamos el password para que sea rápido
        static $password;

        return [
            'name' => fake()->firstName(), 
            'lastname' => fake()->lastName(),
            'dni' => fake()->unique()->regexify('[0-8]{8}[A-Z]'),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'email_verified_at' => now(),
            'password' => $password ?: $password = Hash::make('12345678'), 
            'status' => fake()->randomElement(['yes', 'yes', 'yes', 'yes', 'no']), 
            'role_id' => $role ? $role->id : 1, 
            'remember_token' => Str::random(10),
        ];
        }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'no',
        ]);
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}