<?php

namespace App\Services\Admin;

use App\Factories\Admin\DeliveryPartnerFactory;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class DeliveryPartnerService
{
    public function __construct(
        protected DeliveryPartnerFactory $deliveryPartnerFactory
    ) {}

    /**
     * Get all delivery partners.
     */
    public function getDeliveryPartners(): Collection
    {
        return $this->deliveryPartnerFactory->all();
    }

    /**
     * Get details of a single delivery partner.
     */
    public function getDeliveryPartner(int $id): User
    {
        return $this->deliveryPartnerFactory->find($id);
    }

    /**
     * Store a new delivery partner and their profile.
     */
    public function storeDeliveryPartner(array $data): User
    {
        return $this->deliveryPartnerFactory->create($data);
    }

    /**
     * Update a delivery partner.
     */
    public function updateDeliveryPartner(int|User $user, array $data): bool
    {
        return $this->deliveryPartnerFactory->update($user, $data);
    }
}
