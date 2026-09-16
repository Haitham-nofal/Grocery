<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingRequest;
use App\Http\Resources\SettingResource;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    use ApiResponse;

    /**
     * Display the authenticated user's setting.
     */
    public function show(): JsonResponse
    {
        $setting = Auth::user()->setting;

        if (!$setting) {
            return $this->error("Setting not found", 404);
        }

        return $this->success(new SettingResource($setting), "Settings retrieved successfully", 200);
    }

    /**
     * Update the authenticated user's setting.
     */
    public function update(SettingRequest $request): JsonResponse
    {
        $setting = Auth::user()->setting;

        if (!$setting) {
            return $this->error("Setting not found", 404);
        }

        $setting->update($request->validated());

        return $this->success(new SettingResource($setting), "Settings updated successfully", 200);
    }

    /**
     * Delete the authenticated user's setting.
     */
    public function destroy(): JsonResponse
    {
        $user = Auth::user();
 
        
        $user->delete();
        

      return $this->success(null, "Account deleted successfully", 200);
      
    //   soft delete   بتوعه الي كان مسجل بيهم قبل كده email or  phone هتمسح بس العميل مش هينفع يسجل بي ال 
    //  ينفع يتمسح email and phone من عند ال  unqie لاكن لو شيلنا 
    //  ->nullable()->constrained()->nullOnDelete(); او ممكن نغير العلاقات كلها الي 
    }
}
