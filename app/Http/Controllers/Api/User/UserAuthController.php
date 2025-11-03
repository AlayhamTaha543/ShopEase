<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\CompleteProfileRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\VerifyEmailRequest;
use App\Services\UserServices\UserAuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class UserAuthController extends Controller
{
    private $authService;

    public function __construct(UserAuthService $authService)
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

    public function completeProfile(CompleteProfileRequest $request)
    {


        $user = $this->authService->completeProfile($request);

        return response()->json(['message' => 'Profile completed successfully.'], 200);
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
