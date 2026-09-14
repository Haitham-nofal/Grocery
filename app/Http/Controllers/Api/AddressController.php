<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Address\StoreAddressRequest;
use App\Http\Requests\Address\UpdateAddressRequest;
use App\Http\Resources\Address\AddressResource;
use App\Models\Address;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use function PHPUnit\Framework\isEmpty;

class AddressController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the user's addresses.
     */
    public function index(): JsonResponse
    {
        $addresses = Auth::user()
            ->addresses()
            ->latest()
            ->get();

        if ($addresses->isEmpty()) {
            return $this->error("failed to index Addresses", 404);
        }
        return $this->success( AddressResource::collection($addresses),"all Addresses indexed successfully");
    }

    /**
     * Store a newly created address.
     */
    public function store(StoreAddressRequest $request): JsonResponse
    {
        $user = $request->user();

        if ($request->boolean('is_default')) {
            $user->addresses()->update([
                'is_default' => false,
            ]);
        }

        $address = $user->addresses()->create(
            $request->validated()
        );

        if (!$address) {
            return $this->error("Failed to create address", 500);
        }

        return $this->success(

            new AddressResource($address),
            'Address created successfully',


        );
    }

    /**
     * Display the specified address.
     */
    public function show(Request $request, Address $address): JsonResponse
    {
        $this->authorizeAddress($request, $address);

        if (!$address) {
            return $this->error("Failed to create address", 404);
        }
        return $this->success(
            
             new AddressResource($address),
                  'Address show successfully',
            
        );
    }

    /**
     * Update the specified address.
     */
    public function update(
        UpdateAddressRequest $request,
        Address $address
    ): JsonResponse {
        $this->authorizeAddress($request, $address);

        if ($request->boolean('is_default')) {
            $request->user()
                ->addresses()
                ->whereKeyNot($address->id)
                ->update([
                    'is_default' => false,
                ]);
        }

        $address->update(
            $request->validated()
        );

        if (!$address) {
            return $this->error("Failed to update address", 404);
        }
        return $this->success( new AddressResource($address),"Address Updated successfully");
    }

    /**
     * Remove the specified address.
     */
    public function destroy(Request $request, Address $address): JsonResponse
    {
        $this->authorizeAddress($request, $address);

        $address->delete();

        if (!$address) {
            return $this->error("failed to Delete Address", 404);
        }
        return $this->success("Address Deleted successfully", 200);
    }

    /**
     * Ensure the address belongs to the authenticated user.
     */
    private function authorizeAddress(
        Request $request,
        Address $address
    ): void {
        abort_unless(
            $address->user_id === $request->user()->id,
            403
        );
    }
}
