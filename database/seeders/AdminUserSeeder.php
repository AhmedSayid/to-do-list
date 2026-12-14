<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('SEED_ADMIN_EMAIL');
        $password = env('SEED_ADMIN_PASSWORD');
        if (!$email || !$password) return;
        $user = User::firstOrNew(['email' => $email]);
        if ($user->exists) return;
        $user->forceFill(['name' => env('SEED_ADMIN_NAME', 'Admin'), 'password' => Hash::make($password), 'is_admin' => true, 'email_verified_at' => now()])->save();
    }
}
