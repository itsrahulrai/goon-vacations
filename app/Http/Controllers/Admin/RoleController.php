<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(): View
    {
        return view('admin.roles.index', [
            'roles' => Role::where('guard_name', 'admin')->withCount('permissions')->get(),
            'permissions' => Permission::where('guard_name', 'admin')->orderBy('name')->get()->groupBy(fn ($p) => explode('.', $p->name)[0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('roles', 'name')->where('guard_name', 'admin')],
            'permissions' => ['nullable', 'array'],
        ]);

        $role = Role::create(['name' => $data['name'], 'guard_name' => 'admin']);
        $role->syncPermissions($data['permissions'] ?? []);

        return back()->with('success', 'Role created.');
    }

    public function edit(int $id): View
    {
        return view('admin.roles.edit', [
            'role' => Role::findOrFail($id),
            'permissions' => Permission::where('guard_name', 'admin')->orderBy('name')->get()->groupBy(fn ($p) => explode('.', $p->name)[0]),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $role = Role::findOrFail($id);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('roles', 'name')->where('guard_name', 'admin')->ignore($role->id)],
            'permissions' => ['nullable', 'array'],
        ]);

        $role->update(['name' => $data['name']]);
        $role->syncPermissions($data['permissions'] ?? []);

        return back()->with('success', 'Role updated.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $role = Role::findOrFail($id);

        abort_if($role->name === 'Super Admin', 403, 'The Super Admin role cannot be deleted.');

        $role->delete();

        return back()->with('success', 'Role deleted.');
    }

    // ------------------------------------------------------------ admin users

    public function admins(): View
    {
        return view('admin.roles.admins', [
            'admins' => Admin::with('roles')->latest()->paginate(20),
            'roles' => Role::where('guard_name', 'admin')->pluck('name', 'name'),
        ]);
    }

    public function storeAdmin(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'unique:admins,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'exists:roles,name'],
        ]);

        $admin = Admin::create(collect($data)->except('role')->toArray() + ['status' => true]);
        $admin->syncRoles([$data['role']]);

        return back()->with('success', 'Admin user created.');
    }

    public function updateAdmin(Request $request, int $id): RedirectResponse
    {
        $admin = Admin::findOrFail($id);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', Rule::unique('admins', 'email')->ignore($admin->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', 'exists:roles,name'],
            'status' => ['nullable', 'boolean'],
        ]);

        $payload = collect($data)->except(['role', 'password'])->toArray();
        $payload['status'] = $request->boolean('status');

        if (filled($data['password'] ?? null)) {
            $payload['password'] = $data['password'];
        }

        $admin->update($payload);
        $admin->syncRoles([$data['role']]);

        return back()->with('success', 'Admin user updated.');
    }

    public function destroyAdmin(int $id): RedirectResponse
    {
        abort_if((int) $id === (int) auth('admin')->id(), 403, 'You cannot delete your own account.');

        Admin::findOrFail($id)->delete();

        return back()->with('success', 'Admin user deleted.');
    }

    public function profile(): View
    {
        return view('admin.profile', ['admin' => auth('admin')->user()]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $admin = auth('admin')->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', Rule::unique('admins', 'email')->ignore($admin->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $admin->update($data);

        return back()->with('success', 'Profile updated.');
    }
}
