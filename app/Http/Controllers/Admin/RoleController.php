<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(): View
    {
        $roles = Role::with('permissions')->where('guard_name', 'web')->latest()->paginate(10);

        return view('admin.roles.index', compact('roles'));
    }

    public function create(): View
    {
        $permissions = Permission::where('guard_name', 'web')->get();

        return view('admin.roles.create', compact('permissions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:125', Rule::notIn(['admin']), Rule::unique('roles')->where('guard_name', 'web')],
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['required', 'string', 'distinct', Rule::exists('permissions', 'name')->where('guard_name', 'web')],
        ]);

        DB::transaction(function () use ($request): void {
            $role = Role::create(['name' => $request->name, 'guard_name' => 'web']);
            $role->syncPermissions($request->permissions ?? []);
        });

        return redirect()->route('admin.roles.index')->with('success', __('core.roles.created'));
    }

    public function edit(Role $role): View
    {
        $this->ensureMutable($role);
        $permissions = Permission::where('guard_name', 'web')->get();
        $rolePermissions = $role->permissions->pluck('name')->toArray();

        return view('admin.roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $this->ensureMutable($role);
        $request->validate([
            'name' => ['required', 'string', 'max:125', Rule::notIn(['admin']), Rule::unique('roles')->where('guard_name', 'web')->ignore($role->id)],
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['required', 'string', 'distinct', Rule::exists('permissions', 'name')->where('guard_name', 'web')],
        ]);

        DB::transaction(function () use ($request, $role): void {
            $role->update(['name' => $request->name]);
            $role->syncPermissions($request->permissions ?? []);
        });

        return redirect()->route('admin.roles.index')->with('success', __('core.roles.updated'));
    }

    public function destroy(Role $role): RedirectResponse
    {
        $this->ensureMutable($role);
        $role->delete();

        return redirect()->route('admin.roles.index')->with('success', __('core.roles.deleted'));
    }

    private function ensureMutable(Role $role): void
    {
        abort_unless($role->guard_name === 'web', 404);
        if ($role->name === 'admin') {
            throw ValidationException::withMessages(['name' => __('core.errors.protected_role')])
                ->redirectTo(route('admin.roles.index'));
        }
    }
}
