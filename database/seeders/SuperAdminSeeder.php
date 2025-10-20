<?php
use Illuminate\Database\Seeder;
use App\Models\Superadmin;
use Illuminate\Support\Facades\Hash;

class SuperadminSeeder extends Seeder
{
    public function run()
    {
        Superadmin::create([
            // 'name' => 'Super Admin',
            'email' => 'supafgdfgdmin@example.com',
            'password' => Hash::make('123456'), // 🔥 bcrypt hash
        ]);
    }
}

