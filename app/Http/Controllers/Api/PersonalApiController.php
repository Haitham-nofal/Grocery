<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Resources\ProfileResource;
use App\Models\NotificationPreference;
use App\Models\User;
use App\Services\PersonalServices;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PersonalApiController extends Controller
{
    use ApiResponse;
    public function __construct(public PersonalServices $personal)
    {
      
    }
    /**
     * Display a listing of the resource.
     */
 public function index(): array
{
    $user = Auth::user();

    $user->load([
        'setting',
        'notificationPreferences',
    ]);

    return [
        'settings' => $user->setting,

        'notification_preferences' => $user->notificationPreferences,
    ];
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
public function updateProfile(UpdateProfileRequest $request)
{
    $data = $this->personal->updateProfile(
        $request->validated()
    );

    return $this->success(
        new ProfileResource($data),
        'Profile updated successfully'
    );
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
