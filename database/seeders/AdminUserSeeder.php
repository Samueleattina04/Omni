<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Crea un utente admin approvato per accedere alla dashboard amministrativa.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@antichisapori.local'],
            [
                'first_name' => 'Admin',
                'last_name'  => 'Omni',
                'password'   => Hash::make('AdminOmni!2025'),
                'status'     => 'approved',
                'is_admin'   => true,
            ]
        );
    }
}
