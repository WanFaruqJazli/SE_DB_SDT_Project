<?php

namespace Database\Seeders;

use App\Models\UserAccount;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class NotificationDemoAccountsSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local')) {
            throw new \RuntimeException('Demo account reset is permitted only in a local development environment.');
        }
        foreach (['parent_demo', 'admin_demo'] as $username) {
            $account = UserAccount::findOrFail($username);
            $account->update(['u_password' => Hash::make('AwareDemo123!')]);
        }
        $this->command->warn('Local demo account passwords reset. Never use these credentials in production.');
    }
}
