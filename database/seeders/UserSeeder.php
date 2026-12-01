<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment(['local', 'testing'])) {
            return;
        }
        
        $users = [
            [
                'username' => 'superadmin',
                'first_name' => 'Super',
                'last_name' => 'Admin',
                'roles' => ['super_admin'],
            ],
            [
                'username' => 'admin',
                'first_name' => 'System',
                'last_name' => 'Admin',
                'roles' => ['admin'],
            ],
            [
                'username' => 'user',
                'first_name' => 'Regular',
                'last_name' => 'User',
                'roles' => ['user'],
            ],
            [
                'username' => 'multiuser',
                'first_name' => 'Multi',
                'last_name' => 'User',
                'roles' => ['admin', 'user'],
            ],
        ];

        foreach ($users as $data) {
            $user = User::where('username', $data['username'])->first();

            if (!$user) {
                $user = User::factory()->create([
                    'username' => $data['username'],
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'email' => $data['username'] . '@example.com',
                ]);
            }

            $roleIds = Role::whereIn('name', $data['roles'])
                ->pluck('id');

            $user->roles()->sync($roleIds);
        }
    }
}
