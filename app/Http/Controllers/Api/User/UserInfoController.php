<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserInfoController extends Controller
{
    public function getUserProfile(Request $request)
    {
        // Get authenticated user
        $user = $request->user();

        // Eager load the related location information
        $user->load('locations');

        // Prepare the user profile data
        $profileData = [
            'first_name' => $user->first_name,
            'last_name' => $user->last_name,
            'email' => $user->email,
            'phone_number' => $user->phone_number,
            'date_of_birth' => $user->date_of_birth,
            'profile_image' => $user->getFirstMediaUrl('profile_images'),
            'locations' => $user->locations->map(function ($location) {
                return [
                    'address' => $location->address,
                    'city' => $location->city,
                ];
            }),
        ];

        // Return the profile data as JSON
        return response()->json([
            'profile' => $profileData
        ], 200);
    }
}
