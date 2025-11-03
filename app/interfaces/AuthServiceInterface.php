<?php

namespace App\interfaces;

interface AuthServiceInterface
{
    public function register($request);
    public function login($request);
    public function verifyEmail($request);
    public function logout($request);
}
