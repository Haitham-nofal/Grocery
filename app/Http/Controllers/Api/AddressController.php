<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Address\StoreAddressRequest;
use App\Http\Requests\Address\UpdateAddressRequest;
use App\Http\Resources\Address\AddressResource;
use App\Models\Address;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    /**
     * Display a listing of the user's addresses.
     */
    public function index(): JsonResponse
    {
        $addresses = Auth::user()
            ->addresses()
            ->latest()
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'User addresses retrieved successfully',
            'data' => AddressResource::collection($addresses),
        ]);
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

        return response()->json([
            'status' => true,
            'message' => 'Address created successfully',
            'data' => new AddressResource($address),
        ], 201);
    }

    /**
     * Display the specified address.
     */
    public function show(Request $request, Address $address): JsonResponse
    {
        $this->authorizeAddress($request, $address);

        return response()->json([
            'status' => true,
            'message' => 'Address retrieved successfully',
            'data' => new AddressResource($address),
        ]);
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

        return response()->json([
            'status' => true,
            'message' => 'Address updated successfully',
            'data' => new AddressResource($address->refresh()),
        ]);
    }

    /**
     * Remove the specified address.
     */
public function destroy(Request $request, Address $address): JsonResponse
{
    $this->authorizeAddress($request, $address);

    $address->delete();

    return response()->json([
        'status' => true,
        'message' => 'Address deleted successfully',
    ]);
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
            404
        );
    }
}