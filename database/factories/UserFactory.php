<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'username' => fake()->unique()->userName(),
            'u_name' => fake()->name(),
            'u_email' => fake()->unique()->safeEmail(),
            'u_password' => static::$password ??= bcrypt('password'),
            'u_role' => 'parent',
            'u_acc_status' => 'active',
        ];
    }
}
