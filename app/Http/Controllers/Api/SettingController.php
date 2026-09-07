<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingRequest;
use App\Http\Resources\SettingResource;
use App\Traits\ApiJsonTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    use ApiJsonTrait;
    /**
     * Get authenticated user's settings.
     */
    public function show(): JsonResponse
    {
        $user = Auth::user();

        $setting = $user->setting;

                    if($setting->isEmpty()){
          return $this->errorApiTrait("failed to Show Setting",404);

        }
          return $this->successApiTrait(" Smart List Show successfully",SettingResource::collection($setting),200) ;

   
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

                        if($setting->isEmpty()){
          return $this->errorApiTrait("failed to Create Setting",404);

        }
          return $this->successApiTrait(" Smart List Create successfully",SettingResource::collection($setting),200) ;

    }

    /**
     * Update authenticated user's settings.
     */
    public function update(SettingRequest $request): JsonResponse
    {
        $user = Auth::user();

        $setting = $user->setting;

   

        $setting->update(
            $request->validated()
        );

                        if($setting->isEmpty()){
          return $this->errorApiTrait("failed to Update Setting",404);

        }
          return $this->successApiTrait(" Smart List Updated successfully",SettingResource::collection($setting),200) ;

    }

    /**
     * Delete authenticated user's settings.
     */
    public function destroy(): JsonResponse
    {
        $user = Auth::user();

        $setting = $user->setting;

    

        $setting->delete();

                          if($setting->isEmpty()){
          return $this->errorApiTrait("failed to Delete Setting",404);

        }
          return $this->successApiTrait(" Smart List Deleted successfully",SettingResource::collection($setting),200) ;

    }
}