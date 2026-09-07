<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Address\StoreAddressRequest;
use App\Http\Requests\Address\UpdateAddressRequest;
use App\Http\Resources\Address\AddressResource;
use App\Models\Address;
use App\Traits\ApiJsonTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    use ApiJsonTrait;
    /**
     * Display a listing of the user's addresses.
     */
    public function index(): JsonResponse
    {
        $addresses = Auth::user()
            ->addresses()
            ->latest()
            ->get();

              if($addresses->isEmpty()){
          return $this->errorApiTrait("failed to index Addresses",404);

        }
          return $this->successApiTrait("all Addresses indexed successfully",AddressResource::collection($addresses),200) ;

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

                   if($address->isEmpty()){
          return $this->errorApiTrait("failed to Create Addresses",404);

        }
          return $this->successApiTrait(" Address Create successfully",AddressResource::collection($address),200) ;

    }

    /**
     * Display the specified address.
     */
    public function show(Request $request, Address $address): JsonResponse
    {
        $this->authorizeAddress($request, $address);

                      if($address->isEmpty()){
          return $this->errorApiTrait("failed to Show Address",404);

        }
          return $this->successApiTrait("Address retrieved successfully",AddressResource::collection($address),200) ;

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
 
                       if($address->isEmpty()){
          return $this->errorApiTrait("failed to Update Addresse",404);

        }
          return $this->successApiTrait("Address Updated successfully",AddressResource::collection($address),200) ;

    }

    /**
     * Remove the specified address.
     */
public function destroy(Request $request, Address $address): JsonResponse
{
    $this->authorizeAddress($request, $address);

    $address->delete();

                   if($address->isEmpty()){
          return $this->errorApiTrait("failed to Delete Address",404);

        }
          return $this->successApiTrait("Address Deleted successfully",200) ;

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