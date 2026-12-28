<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Demo account for local use only.
        $photographer = User::firstOrNew(['email' => 'photographer@example.com']);
        $photographer->name = 'Demo Photographer';
        $photographer->password = 'password';
        $photographer->role = 'photographer';
        $photographer->save();
    }
}
