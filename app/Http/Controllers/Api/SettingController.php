<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingRequest;
use App\Http\Resources\SettingResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    /**
     * Get authenticated user's settings.
     */
    public function show(): JsonResponse
    {
        $user = Auth::user();

        $setting = $user->setting;

        if (!$setting) {
            return response()->json([
                'message' => 'Settings not found.',
            ], 404);
        }

        return response()->json([
            'message' => 'Settings retrieved successfully.',
            'data' => new SettingResource($setting),
        ]);
    }

    /**
     * Create settings for authenticated user.
     */
    public function store(SettingRequest $request): JsonResponse
    {
        $user = Auth::user();

        if ($user->setting) {
            return response()->json([
                'message' => 'Settings already exist for this user.',
            ], 409);
        }

        $setting = $user->setting()->create(
            $request->validated()
        );

        return response()->json([
            'message' => 'Settings created successfully.',
            'data' => new SettingResource($setting),
        ], 201);
    }

    /**
     * Update authenticated user's settings.
     */
    public function update(SettingRequest $request): JsonResponse
    {
        $user = Auth::user();

        $setting = $user->setting;

        if (!$setting) {
            return response()->json([
                'message' => 'Settings not found.',
            ], 404);
        }

        $setting->update(
            $request->validated()
        );

        return response()->json([
            'message' => 'Settings updated successfully.',
            'data' => new SettingResource($setting->fresh()),
        ]);
    }

    /**
     * Delete authenticated user's settings.
     */
    public function destroy(): JsonResponse
    {
        $user = Auth::user();

        $setting = $user->setting;

        if (!$setting) {
            return response()->json([
                'message' => 'Settings not found.',
            ], 404);
        }

        $setting->delete();

        return response()->json([
            'message' => 'Settings deleted successfully.',
        ]);
    }
}