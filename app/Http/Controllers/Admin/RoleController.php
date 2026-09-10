<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRoleRequest;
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

    public function permissions(): View
    {
        $permissionsMatrix = $this->roleService->getPermissionsMatrix();

        return view('admin.roles.permissions', compact('permissionsMatrix'));
    }

    public function roleDetails(int $id): View
    {
        $role = $this->roleService->getRoleDetails($id);

        return view('admin.roles.show', compact('role'));
    }

    public function adminUsers(): View
    {
        $adminUsers = $this->roleService->getAdminUsers();

        return view('admin.roles.admin-users', compact('adminUsers'));
    }

    public function storeRole(StoreRoleRequest $request): RedirectResponse
    {
        $this->roleService->storeRole($request->validated());

        return back()->with('success', 'Role created successfully.');
    }
}
