<?php

namespace App\Services\AdminServices;

use App\Helpers\AuthHelper;
use App\Helpers\EmailHelper;
use App\Models\Admin;
use App\Models\StoreAdmin;
use App\interfaces\AuthServiceInterface;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Exceptions\UnauthorizedException;

class AdminAuthService implements AuthServiceInterface
{
    protected $authHelper;

    public function __construct(AuthHelper $authHelper)
    {
        $this->authHelper = $authHelper;
    }
    public function register($request)
    {

        $user = Admin::where('email', $request->email)->first();
        if ($user === null) {
            throw new \Exception('Unregistered Email .');
        }
        if (!$user->hasRole($request->role)) {
            throw new UnauthorizedException(401, "User does not have the correct role.");
        }
        $verificationCode = rand(100000, 999999);
        $user->update([
            'name' => $request->name,
            'password' => Hash::make($request->password),

        ]);
        // Send verification code to email
        EmailHelper::sendVerificationCode($request->email, $verificationCode);

        return $user;
    }

    public function login($request)
    {
        // Find the user by email
        $user = Admin::where('email', $request->email)->first();

        // Check if user exists and password is correct
        if (!$user || !Hash::check($request->password, $user->password)) {
            throw new \Exception('Invalid credentials');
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
                'name' => $user->name,
                'email' => $user->email,
                'status' => $user->status,
            ],
            'role' => $user->getRoleNames()->first(),
            'permissions' => $user->getAllPermissions()->pluck('name'),
        ];
    }


    public function verifyEmail($request)
    {
        return $this->authHelper->verifyEmail($request->email, $request->role, $request->verification_code);
    }

    public function logout($request)
    {
        $user = $request->user();
        if (!$user->hasRole($request->role)) {
            throw new UnauthorizedException(401, "User does not have the correct role.");
        }
        $user->update(['status' => 'inactive']);
        $user->currentAccessToken()->delete();

        return 'Logged out successfully.';
    }
}
