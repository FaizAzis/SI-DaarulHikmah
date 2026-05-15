<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Reset cache Spatie (Penting agar perubahan langsung terbaca)
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 2. Buat Role menggunakan firstOrCreate agar tidak error jika seeder dijalankan 2x
        $roleAdmin = Role::firstOrCreate(['name' => 'admin']);
        $roleStaff = Role::firstOrCreate(['name' => 'staff']);
        $roleGuest = Role::firstOrCreate(['name' => 'guest']);

        // 3. Buat User Admin (Jika belum ada)
        $admin = User::firstOrCreate(
            ['email' => 'admin@pondok.com'],
            [
                'name' => 'Admin Super',
                'password' => Hash::make('password'),
            ]
        );
        $admin->syncRoles($roleAdmin); // syncRoles lebih aman daripada assignRole untuk mencegah duplikasi

        // 4. Buat User Staff (Contoh)
        $staff = User::firstOrCreate(
            ['email' => 'staff@pondok.com'],
            [
                'name' => 'Ustaz Pembimbing',
                'password' => Hash::make('password'),
            ]
        );
        $staff->syncRoles($roleStaff);

        // 5. Buat User Guest/Wali Santri (Contoh)

        $santri = \App\Models\Santri::query()->first();
        $guest = User::firstOrCreate(
            ['email' => 'wali@santri.com'],
            [
                'name' => 'Wali Santri Ahmad',
                'password' => Hash::make('password'),
                'santri_id' => $santri->id(),
            ]
        );
        $guest->syncRoles($roleGuest);
    }
}
