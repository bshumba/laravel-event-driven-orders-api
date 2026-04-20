<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use App\Services\V1\AuthService;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\LoginRequest;
use App\Http\Requests\V1\StoreRegisterRequest;

class AuthController extends Controller
{
    public function __construct(protected AuthService $auth_service) {}

    public function register(StoreRegisterRequest $request)
    {
        $response = $this->auth_service->register($request->validated());
        return response()->json($response, 201);
    }

    public function login(LoginRequest $request)
    {
        $response = $this->auth_service->login($request->validated());
        return response()->json($response);
    }
}
