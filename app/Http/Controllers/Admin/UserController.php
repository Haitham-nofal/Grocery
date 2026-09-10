<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Services\Admin\UserManagementService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(
        protected UserManagementService $userService
    ) {}

    public function index(Request $request): View
    {
        $role = $request->query('role', 'all');
        $search = $request->query('search');

        $users = $this->userService->getUsers($role, $search);

        return view('admin.users.index', compact('users', 'role'));
    }

    public function customers(): View
    {
        $users = $this->userService->getUsers('customer');

        return view('admin.users.customers', compact('users'));
    }

    public function deliveryPartners(): View
    {
        $users = $this->userService->getUsers('delivery_partner');

        return view('admin.users.delivery-partners', compact('users'));
    }

    public function supportAgents(): View
    {
        $users = $this->userService->getUsers('support_agent');

        return view('admin.users.support-agents', compact('users'));
    }

    public function admins(): View
    {
        $users = $this->userService->getUsers('admin');

        return view('admin.users.admins', compact('users'));
    }

    public function show(int $id): View
    {
        $user = $this->userService->getUserDetails($id);

        return view('admin.users.show', compact('user'));
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $this->userService->storeUser($request->validated());

        return back()->with('success', 'User account created successfully.');
    }

    public function update(UpdateUserRequest $request, int $id): RedirectResponse
    {
        $this->userService->updateUser($id, $request->validated());

        return back()->with('success', 'User details updated successfully.');
    }
}
