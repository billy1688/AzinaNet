<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\CorePermissions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    public function index(): View
    {
        $permissions = Permission::where('guard_name', 'web')->latest()->paginate(15);

        return view('admin.permissions.index', compact('permissions'));
    }

    public function create(): View
    {
        return view('admin.permissions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate(['name' => ['required', 'string', 'max:125', Rule::notIn(CorePermissions::ALL), Rule::unique('permissions')->where('guard_name', 'web')]]);
        Permission::create(['name' => $request->name, 'guard_name' => 'web']);

        return redirect()->route('admin.permissions.index')->with('success', __('core.permissions.created'));
    }

    public function edit(Permission $permission): View
    {
        $this->ensureMutable($permission);

        return view('admin.permissions.edit', compact('permission'));
    }

    public function update(Request $request, Permission $permission): RedirectResponse
    {
        $this->ensureMutable($permission);
        $request->validate(['name' => ['required', 'string', 'max:125', Rule::notIn(CorePermissions::ALL), Rule::unique('permissions')->where('guard_name', 'web')->ignore($permission->id)]]);
        $permission->update(['name' => $request->name]);

        return redirect()->route('admin.permissions.index')->with('success', __('core.permissions.updated'));
    }

    public function destroy(Permission $permission): RedirectResponse
    {
        $this->ensureMutable($permission);
        $permission->delete();

        return redirect()->route('admin.permissions.index')->with('success', __('core.permissions.deleted'));
    }

    private function ensureMutable(Permission $permission): void
    {
        abort_unless($permission->guard_name === 'web', 404);
        if (in_array($permission->name, CorePermissions::ALL, true)) {
            throw ValidationException::withMessages(['name' => __('core.errors.protected_permission')]);
        }
    }
}
