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
     * Get authenticated user's settings.
     */
    public function show(): JsonResponse
    {
        $user = Auth::user();

        $setting = $user->setting;
 
                    if(!$setting){
          return $this->error("failed to Show Setting",404);

        }
          return $this->success([" Smart List Show successfully",new SettingResource($setting)],200) ;

   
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

                        if(!$setting){
          return $this->error("failed to Create Setting",404);

        }
          return $this->success([" Smart List Create successfully",new SettingResource($setting)],200) ;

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

                        if(!$setting){
          return $this->error("failed to Update Setting",404);

        }
          return $this->success([" Smart List Updated successfully",new SettingResource($setting)],200) ;

    }

    /**
     * Delete authenticated user's settings.
     */
    public function destroy(): JsonResponse
    {
        $user = Auth::user();

        $setting = $user->setting;

    

        $setting->delete();

                          if(!$setting){
          return $this->error("failed to Delete Setting",404);

        }
          return $this->success([" Smart List Deleted successfully",new SettingResource($setting)],200) ;

    }
}