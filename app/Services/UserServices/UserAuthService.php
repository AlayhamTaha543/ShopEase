<?php

namespace App\Services\UserServices;

use App\Helpers\AuthHelper;
use App\Helpers\EmailHelper;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Exceptions\UnauthorizedException;

class UserAuthService
{
    protected $authHelper;

    public function __construct(AuthHelper $authHelper)
    {
        $this->authHelper = $authHelper;
    }
    public function register($request)
    {
        // Check if the email already exists
        $emailExists = User::where('email', $request->email)->exists();

        if ($emailExists) {
            throw new \Exception('The email address is already registered.');
        }

        if ($request->role !== 'user') {
            throw new \Exception('Invalid role selected.');
        }

        $verificationCode = rand(100000, 999999);
        $user = User::create([
            'email' => $request->email,
            'verification_code' => $verificationCode,
            'password' => Hash::make($request->password),
        ]);

        // Assign role based on the user's selection
        $user->assignRole($request->role);

        // Send verification code to email
        EmailHelper::sendVerificationCode($request->email, $verificationCode);

        return $user;
    }


    public function login($request)
    {
        // Find the user by email
        $user = User::where('email', $request->email)->first();

        // Check if user exists and password is correct
        if (!$user) {
            throw new \Exception('Invalid email');
        }
        if (!Hash::check($request->password, $user->password)) {
            throw new \Exception('Invalid password');
        }


        // Ensure the role matches
        if (!$user->hasRole($request->role)) {
            throw new UnauthorizedException(401, "User does not have the correct role.");
        }

        // Create and return token
        $token = $user->createToken('auth_token')->plainTextToken;

        // Update token expiration
        $user->tokens->last()->update(['expires_at' => now()->addHours(1)]);

        // Update user status
        $user->update(['status' => 'active']);

        return [
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'phone_number' => $user->phone_number,
                'email' => $user->email,
                'status' => $user->status,
                'locations' => $user->locations,
                'profile_image' => $user->profile_image,
            ],
            'role' => $user->getRoleNames()->first(),
            'permissions' => $user->getAllPermissions()->pluck('name'),
        ];
    }

    public function verifyEmail($request)
    {
        return $this->authHelper->verifyEmail($request->email, $request->role, $request->verification_code);
    }
    public function completeProfile($request)
    {
        $user = $request->user();
        // if (!$user->hasPermissionTo('manage profile')) {
        //     throw UnauthorizedException::forPermissions(['manage profile']);
        // }

        if ($request->hasFile('profile_image')) {
            $user->addMediaFromRequest('profile_image')
                ->toMediaCollection('profile_images');
        }

        if ($request->has('password')) {
            $user->password = Hash::make($request->password);
        }
        if ($request->has('phone_number')) {
            $user->phone_number = $request->phone_number;
        }
        $user->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'date_of_birth' => $request->date_of_birth,
            'location' => $request->location,
        ]);


        $user->locations()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'address' => $request->address,
                'city' => $request->city,
            ]
        );

        if (Auth::check()) {
            Log::info('User authenticated: ' . Auth::id());
        } else {
            Log::info('User not authenticated');
            throw new \Exception('Authentication failed.');
        }

        return $user;
    }

    public function logout($request)
    {
        $user = $request->user();
        $user->update(['status' => 'inactive']);
        $user->currentAccessToken()->delete();

        return 'Logged out successfully.';
    }

    /**
     * Get the guard for the specific role.
     *
     * @param string $role
     * @return string
     */
    private function getGuardForRole(string $role): string
    {
        $guards = [
            'customer' => 'user',
            'store_owner' => 'store-admin',
            'driver' => 'driver',
        ];

        return $guards[$role] ?? 'user'; // Default to 'user' guard
    }
    // public function register($request){
    //     // Validate role
    //     $roles = ['store_owner', 'driver', 'customer']; // Allowed roles
    //     if (!in_array($request->role, $roles)) {
    //         throw new \Exception('Invalid role selected.');
    //     }

    //     $verificationCode = rand(100000, 999999);
    //     $user = User::create([
    //         'email' => $request->email,
    //         'verification_code' => $verificationCode,
    //         'password' => Hash::make($request->password),
    //     ]);

    //     // Assign role based on the user's selection
    //     $user->assignRole($request->role);

    //     // Send verification code to email
    //     Mail::raw("Your verification code is: $verificationCode", function ($message) use ($request) {
    //         $message->to($request->email)->subject('Email Verification Code');
    //     });

    //     return $user;
    // }

    // public function login($request) {
    //     $user = User::where('email', $request->email)->firstOrFail();

    //     // Ensure the role matches
    //     if (!$user->hasRole($request->role)) {
    //         throw new UnauthorizedException(401, "User does not have the correct role.");
    //     }

    //     if (!Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
    //         throw new \Exception('Invalid credentials');
    //     }

    //     $token = $user->createToken('auth_token')->plainTextToken;
    //     $user->tokens->last()->update(['expires_at' => now()->addHours(1)]);
    //     $user->update(['status' => 'active']);

    //     return [
    //         'access_token' => $token,
    //         'token_type' => 'Bearer',
    //         'user' => [
    //             'first_name' => $user->first_name,
    //             'last_name' => $user->last_name,
    //             'phone_number' => $user->phone_number,
    //             'email' => $user->email,
    //             'status' => $user->status,
    //             'locations' => $user->locations,
    //             'profile_image' => $user->profile_image,
    //         ],
    //         'role' => $user->getRoleNames()->first(),
    //         'permissions' => $user->getAllPermissions()->pluck('name'),
    //     ];
    // }

    // public function verifyEmail($request){
    //     $user = User::where('email', $request->email)->where('verification_code', $request->verification_code)->first();

    //     if (!$user) {
    //         throw new \Exception('Invalid verification code.');
    //     }

    //     $token = $user->createToken('auth_token')->plainTextToken;
    //     $user->tokens->last()->update(['expires_at' => now()->addHours(1)]);

    //     $user->update([
    //         'verification_code' => $request->verification_code,
    //         'email_verified_at' => now(),
    //     ]);

    //     return [
    //         'access_token' => $token,
    //         'token_type' => 'Bearer',
    //         'user' => $user,
    //         'role' => $user->getRoleNames()->first(),
    //         'permissions' => $user->getAllPermissions()->pluck('name'),
    //     ];
    // }

    // public function completeProfile($request)
    // {
    //     $user = $request->user();

    //     if (!$user->hasPermissionTo('update profile')) {
    //         throw UnauthorizedException::forPermissions(['update profile']);
    //     }

    //     if ($request->hasFile('profile_image')) {
    //         $user->addMediaFromRequest('profile_image')
    //             ->toMediaCollection('profile_images');
    //     }

    //     if ($request->has('password')) {
    //         $user->password = Hash::make($request->password);
    //     }

    //     $user->update([
    //         'first_name' => $request->first_name,
    //         'last_name' => $request->last_name,
    //         'phone_number' => $request->phone_number,
    //         'date_of_birth' => $request->date_of_birth,
    //         'location' => $request->location,
    //     ]);

    //     $user->locations()->updateOrCreate(
    //         ['user_id' => $user->id],
    //         [
    //             'address' => $request->address,
    //             'city' => $request->city,
    //         ]
    //     );

    //     if (Auth::check()) {
    //         Log::info('User authenticated: ' . Auth::id());
    //     } else {
    //         Log::info('User not authenticated');
    //         throw new \Exception('Authentication failed.');
    //     }

    //     return $user;
    // }



    // public function logout($request)
    // {
    //     $user = $request->user();
    //     $user->update([
    //         'status' => 'inactive'
    //     ]);
    //     $user->currentAccessToken()->delete();

    //     return 'Logged out successfully.';
    // }
}