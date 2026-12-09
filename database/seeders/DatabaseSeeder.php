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
        // 1. Admin Account
        User::query()->updateOrCreate(
            ['email' => 'walidthohir@gamil.com'],
            [
                'name' => 'Abdwalid123',
                'username' => 'Abdwalid123',
                'password' => Hash::make('Abdwalid123'),
                'email_verified_at' => now(),
                'is_admin' => true,
            ]
        );

        // 2. Default Settings (Event dibiarkan kosong sesuai permintaan)
        $defaults = [
            'platform_name' => 'LombokHype',
            'creator_name' => 'walidthohir@gamil.com',
            'creator_url' => 'mailto:walidthohir@gamil.com',
            'creator_bio' => 'Dibangun untuk memudahkan komunitas, kampus, dan panitia lomba di Lombok mempublikasikan event serta mengelola pendaftaran secara gratis.',
            'contact_whatsapp' => '081234567890',
            'contact_email' => 'walidthohir@gamil.com',
            'verification_hold_hours' => '24',
        ];

        foreach ($defaults as $key => $value) {
            Setting::setValue($key, $value);
        }
    }
}
