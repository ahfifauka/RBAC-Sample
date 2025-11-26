<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $roles = ['superadmin', 'manager', 'cashier', 'staff'];
        foreach ($roles as $role) {
            Role::create(['name' => $role]);
        }

        $permissions = [
            'produk-create',
            'produk-update',
            'produk-delete',
            'transaksi-create',
            'laporan-read',
            'update-user-permission',
            'role-create',
            'role-update',
            'role-delete',
            'permission-create',
            'permission-update',
            'permission-delete',
            'user-create',
            'user-update',
            'user-delete',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        $user = User::create([
            'name'  => 'admin',
            'email' => 'admin@admin.com',
            'password' => bcrypt('admin123'),
            'role_id' => Role::where('name', 'superadmin')->first()->id,
        ]);

        // Assign all permissions to admin role
        $permissions = Permission::all();
        foreach ($permissions as $permission) {
            DB::table('role_permission')->insert([
                'role_id' => $user->role_id,
                'permission_id' => $permission->id,
            ]);
        }

        // Assign all permissions to admin user
        $permissions = Permission::all();
        foreach ($permissions as $permission) {
            DB::table('user_permission')->insert([
                'user_id' => $user->id,
                'permission_id' => $permission->id,
            ]);
        }
    }
}
