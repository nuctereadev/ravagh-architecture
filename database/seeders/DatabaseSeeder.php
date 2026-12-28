<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class DatabaseSeeder extends Seeder
{
    private const WEAK_PASSWORDS = [
        'ravaq1405',
        'ravaq1234',
        'password',
        '123456',
        '12345678',
        '123456789',
        '1234567890',
        'admin',
        'admin123',
        'qwerty',
        'changeme',
    ];

    public function run(): void
    {
        $this->call(SiteContentSeeder::class);

        self::seedAdminFromEnv();
    }

    public static function seedAdminFromEnv(): void
    {
        $email = trim((string) env('ADMIN_EMAIL', 'admin@ravaqstudio.ir'));
        $password = (string) env('ADMIN_PASSWORD', '');

        if ($email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Log::warning('Admin user was not seeded: invalid or empty ADMIN_EMAIL.');

            return;
        }

        if (! self::isStrongAdminPassword($password)) {
            Log::warning('Admin user was not seeded: ADMIN_PASSWORD must be set to a strong password (at least 12 characters).');

            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'مدیر استودیو رواق',
                'password' => Hash::make($password),
            ],
        );
    }

    public static function isStrongAdminPassword(string $password): bool
    {
        if (mb_strlen($password) < 12) {
            return false;
        }

        return ! in_array(strtolower($password), self::WEAK_PASSWORDS, true);
    }
}
