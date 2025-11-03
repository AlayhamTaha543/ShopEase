<?php

namespace App\Http\Controllers\Api\StoreOwner;


use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\VerifyEmailRequest;
use App\Services\StoreOwnerServices\StoreOwnerAuthService;
use Illuminate\Http\Request;


class StoreAdminAuthController extends Controller
{
    private $authService;

    public function __construct(StoreOwnerAuthService $authService)
    {
        $this->authService = $authService;
    }

    public function register(RegisterRequest $request)
    {
        $user = $this->authService->register($request);

        return response()->json(['message' => 'Verification code sent.'], 201);
    }

    public function verifyEmail(VerifyEmailRequest $request)
    {

        $data = $this->authService->verifyEmail($request);

        return response()->json($data, 200);
    }

    public function login(LoginRequest  $request)
    {

        $data = $this->authService->login($request);

        return response()->json($data, 200);
    }

    public function logout(Request $request)
    {
        $message = $this->authService->logout($request);

        return response()->json(['message' => $message], 200);
    }
}
