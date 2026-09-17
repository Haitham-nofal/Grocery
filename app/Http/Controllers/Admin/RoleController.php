<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRoleRequest;
use App\Http\Requests\Admin\UpdateRoleRequest;
use App\Models\Role;
use App\Services\Admin\RolePermissionService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class RoleController extends Controller
{
    public function __construct(
        protected RolePermissionService $roleService
    ) {}

    public function roles(): View
    {
        $roles = $this->roleService->getRoles();

        return view('admin.roles.index', compact('roles'));
    }

    public function create(): View
    {
        $permissions = $this->roleService->getAllPermissions();

        return view('admin.roles.create', compact('permissions'));
    }

    public function roleDetails(Role $role): View
    {
        $role = $this->roleService->getRoleDetails($role);

        return view('admin.roles.show', compact('role'));
    }

    public function storeRole(StoreRoleRequest $request): RedirectResponse
    {
        $this->roleService->storeRole($request->validated());

        return redirect()->route('admin.roles.index')->with('success', 'Role created successfully.');
    }

    public function edit(Role $role): View
    {
        $role = $this->roleService->getRoleDetails($role);
        $permissions = $this->roleService->getAllPermissions();

        return view('admin.roles.edit', compact('role', 'permissions'));
    }

    public function update(UpdateRoleRequest $request, Role $role): RedirectResponse
    {
        $this->roleService->updateRole($role, $request->validated());

        return redirect()->route('admin.roles.index')->with('success', 'Role updated successfully.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        $result = $this->roleService->deleteRole($role);

        if (! $result['success']) {
            return redirect()->route('admin.roles.index')->with('error', $result['message']);
        }

        return redirect()->route('admin.roles.index')->with('success', $result['message']);
    }
}
