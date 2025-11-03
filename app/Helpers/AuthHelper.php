<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use PharIo\Manifest\Email;

class AuthHelper
{
    protected $roleModelHelper;

    public function __construct(RoleModelHelper $roleModelHelper)
    {
        $this->roleModelHelper = $roleModelHelper;
    }

    /**
     * Verify email and return the access token, user info, and permissions.
     *
     * @param int $userId
     * @param string $role
     * @param string $verificationCode
     * @return array
     * @throws \Exception
     */
    public function verifyEmail(String $email, string $role, string $verificationCode): array
    {
        // Get the model for the specified role
        $model = $this->roleModelHelper->getModelForRole($role);
        // Query the corresponding model based on the role
        $user = $model::where('email', $email)
            ->where('verification_code', $verificationCode)
            ->first();

        if (!$user) {
            throw new \Exception('Invalid verification code.');
        }

        // Ensure a role is assigned during registration
        if (!$user->roles()->exists()) {
            // Assign a default role if none exists
            $user->assignRole('user');
        }

        // Create and return the token
        $token = $user->createToken('auth_token')->plainTextToken;
        $user->tokens->last()->update(['expires_at' => now()->addHours(1)]);

        // Update user verification status
        $user->update([
            'verification_code' => null,
            'email_verified_at' => now(),
        ]);

        // Return token and user info
        return [
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
            'role' => $user->getRoleNames()->first(),
            'permissions' => $user->getAllPermissions()->pluck('name'),
        ];
    }
}
