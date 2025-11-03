<?php

namespace App\Services\AdminServices;

use App\Models\Admin;
use App\Models\LoginAttempt;

class AuthenticationService
{
    public function customLogin(Admin $user)
    {
        $this->checkUserStatus($user);
        $this->createUserSession($user);
        $this->logLoginAttempt($user);
    }
    protected function checkUserStatus($user)
    {
        if (!$user->is_active) {
            throw new \Exception('User account is not active');
        }
    }

    protected function createUserSession($user)
    {
        // Custom session creation logic
        session([
            'authenticated_user' => $user->id,
            'login_timestamp' => now()
        ]);
    }

    protected function logLoginAttempt($user)
    {
        // Log login attempt in a custom log or database
        LoginAttempt::create([
            'user_id' => $user->id,
            'login_at' => now(),
            'ip_address' => request()->ip()
        ]);
    }
}
