<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'مدير النظام',
            'email' => 'admin@sharing.test',
            'password' => Hash::make('password'),
        ]);

        foreach (Setting::defaults() as $key => $value) {
            Setting::set($key, $value);
        }
    }
}
