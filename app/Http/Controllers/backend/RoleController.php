<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::where('guard_name', 'web')->withCount('permissions')->orderBy('name')->get();
        $catalog = config('role_access.permissions');

        return view('backend.roles.index', compact('roles', 'catalog'));
    }

    public function create()
    {
        $role = new Role();
        $catalog = config('role_access.permissions');
        $selected = [];

        return view('backend.roles.form', compact('role', 'catalog', 'selected'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80', 'regex:/^[\pL\pN _-]+$/u', Rule::unique('roles', 'name')->where('guard_name', 'web')],
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['required', 'string', 'distinct', Rule::in(array_keys(config('role_access.permissions')))],
        ]);

        DB::transaction(function () use ($validated) {
            $role = Role::create(['name' => $validated['name'], 'guard_name' => 'web']);
            $this->savePermissions($role, $validated['permissions'] ?? []);
        });

        return redirect()->route('admin.roles.index')->with('success', 'Роль создана.');
    }

    public function edit(Role $role)
    {
        $this->ensureEditable($role);
        $catalog = config('role_access.permissions');
        $selected = $role->permissions->pluck('name')->all();

        return view('backend.roles.form', compact('role', 'catalog', 'selected'));
    }

    public function update(Request $request, Role $role)
    {
        $this->ensureEditable($role);
        $validated = $request->validate([
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['required', 'string', 'distinct', Rule::in(array_keys(config('role_access.permissions')))],
        ]);

        DB::transaction(fn () => $this->savePermissions($role, $validated['permissions'] ?? []));

        return redirect()->route('admin.roles.index')->with('success', 'Доступы роли сохранены.');
    }

    private function ensureEditable(Role $role): void
    {
        abort_unless($role->guard_name === 'web', 404);
        abort_if($role->name === 'admin', 403, 'Роль admin имеет полный доступ и защищена от изменений.');
    }

    private function savePermissions(Role $role, array $names): void
    {
        $catalog = array_keys(config('role_access.permissions'));
        $otherPermissions = $role->permissions->filter(fn ($permission) => !in_array($permission->name, $catalog, true));
        $permissions = collect($names)->map(fn ($name) => Permission::findOrCreate($name, 'web'));
        $role->syncPermissions($otherPermissions->merge($permissions));
    }
}
