<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Src\Infrastructure\Persistence\Eloquent\Models\RoleModel;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['landlord', 'tenant'];

        foreach ($roles as $role) {
            RoleModel::firstOrCreate(['name' => $role]);
        }
    }
}
