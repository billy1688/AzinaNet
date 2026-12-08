<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use App\Services\AdminAccountGuard;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', ['users' => User::with('roles')->latest()->paginate(10)]);
    }

    public function create(): View
    {
        return view('admin.users.create', ['roles' => Role::where('guard_name', 'web')->get()]);
    }

    public function store(UserRequest $request, AdminAccountGuard $guard): RedirectResponse
    {
        DB::transaction(function () use ($request, $guard): void {
            $guard->lock();
            $user = User::create($request->safe()->only(['name', 'email', 'password']));
            $user->syncRoles($request->validated('roles', []));
        });

        return to_route('admin.users.index')->with('success', __('core.users.created'));
    }

    public function edit(User $user): View
    {
        Gate::authorize('update', $user);

        return view('admin.users.edit', ['user' => $user, 'roles' => Role::where('guard_name', 'web')->get(), 'userRoles' => $user->roles->pluck('name')->all()]);
    }

    public function update(UserRequest $request, User $user, AdminAccountGuard $guard): RedirectResponse
    {
        DB::transaction(function () use ($request, $user, $guard): void {
            $guard->lock();
            $user->refresh();
            Gate::authorize('update', $user);
            if ($request->exists('roles') && ! in_array('admin', $request->validated('roles'), true)) {
                $guard->preventLastAdminRemoval($user);
            }
            $data = $request->safe()->only(['name', 'email']);
            if ($request->filled('password')) {
                $data['password'] = $request->validated('password');
            }
            if ($data['email'] !== $user->email) {
                $user->email_verified_at = null;
            }
            $user->fill($data)->save();
            if ($request->exists('roles')) {
                $user->syncRoles($request->validated('roles'));
            }
        });

        return to_route('admin.users.index')->with('success', __('core.users.updated'));
    }

    public function destroy(User $user, AdminAccountGuard $guard): RedirectResponse
    {
        DB::transaction(function () use ($user, $guard): void {
            $guard->lock();
            $user->refresh();
            Gate::authorize('delete', $user);
            $guard->preventLastAdminRemoval($user);
            $user->delete();
        });

        return to_route('admin.users.index')->with('success', __('core.users.deleted'));
    }
}
