<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $allPermissionArray = config('acl.permissions');

        foreach ($allPermissionArray as $type => $allPermissions) {

            foreach ($allPermissions as $permissionName => $permissionValues) {
                foreach ($permissionValues as $permission) {
                    Permission::findOrCreate($type.'.'.$permissionName.'.'.$permission);
                }
            }
        }
    }
}
