<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        $registrar = app(PermissionRegistrar::class);
        $registrar->forgetCachedPermissions();

        DB::transaction(function () {
            $catalog = config('role_access.permissions');
            $permissions = collect($catalog)->mapWithKeys(
                fn ($definition, $name) => [$name => Permission::findOrCreate($name, 'web')]
            );

            $userRole = Role::findOrCreate('user', 'web');
            $defaults = $permissions->filter(fn ($permission, $name) => !empty($catalog[$name]['default']));
            $userRole->givePermissionTo($defaults->values());

            $superAdmin = Role::where('name', 'super-admin')->where('guard_name', 'web')->first();
            if ($superAdmin) {
                $superAdmin->givePermissionTo(
                    $permissions->only(['access.inventory.all', 'access.classroom.override'])->values()
                );
            }
        });

        $registrar->forgetCachedPermissions();
    }

    public function down(): void
    {
        $registrar = app(PermissionRegistrar::class);
        $registrar->forgetCachedPermissions();

        Permission::where('guard_name', 'web')
            ->whereIn('name', array_keys(config('role_access.permissions')))
            ->delete();

        $registrar->forgetCachedPermissions();
    }
};
