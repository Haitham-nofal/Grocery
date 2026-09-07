<?php

namespace App\Factories\Admin;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class DeliveryPartnerFactory
{
    /**
     * Get all delivery partners with profiles and recent metrics.
     */
    public function all(): Collection
    {
        return User::query()
            ->whereHas('role', fn ($q) => $q->where('name', 'delivery_partner'))
            ->with(['role', 'deliveryProfile'])
            ->withCount('deliveries')
            ->latest('id')
            ->get();
    }

    /**
     * Find a delivery partner by ID with their relations.
     */
    public function find(int $id): User
    {
        return User::query()
            ->whereHas('role', fn ($q) => $q->where('name', 'delivery_partner'))
            ->with(['role', 'deliveryProfile'])
            ->withCount('deliveries')
            ->findOrFail($id);
    }

    /**
     * Create and persist a new delivery partner along with their profile.
     */
    public function create(array $data): User
    {
        $role = $this->findRole();

        $user = User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => $data['password'],
            'role_id' => $role->id,
            'mfa_enabled' => false,
        ]);

        $user->deliveryProfile()->create([
            'vehicle_type' => $data['vehicle_type'] ?? 'motorcycle',
            'vehicle_plate_number' => $data['vehicle_plate_number'] ?? null,
            'license_number' => $data['license_number'] ?? null,
            'national_id' => $data['national_id'] ?? null,
            'current_zone' => $data['current_zone'] ?? null,
            'availability_status' => $data['availability_status'] ?? 'available',
            'rating' => 5.00,
            'completed_trips' => 0,
        ]);

        return $user;
    }

    /**
     * Update a delivery partner and/or their profile.
     */
    public function update(int|User $user, array $data): bool
    {
        $model = $user instanceof User ? $user : $this->find($user);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $userData = array_intersect_key($data, array_flip(['name', 'email', 'phone', 'password']));
        if (! empty($userData)) {
            $model->update($userData);
        }

        $profileData = array_intersect_key($data, array_flip([
            'vehicle_type', 'vehicle_plate_number', 'license_number',
            'national_id', 'current_zone', 'availability_status',
        ]));

        if (! empty($profileData) && $model->deliveryProfile) {
            $model->deliveryProfile->update($profileData);
        }

        return true;
    }

    /**
     * Get or create the delivery partner role.
     */
    public function findRole(): Role
    {
        return Role::firstOrCreate(['name' => 'delivery_partner']);
    }
}
