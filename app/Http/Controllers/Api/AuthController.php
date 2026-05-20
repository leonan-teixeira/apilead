<?php

namespace App\Http\Controllers\Api;

use App\Actions\Auth\LoginAction;
use App\Actions\Auth\LogoutAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AuthController extends Controller
{
    public function login(LoginRequest $request, LoginAction $action): JsonResponse
    {
        $data = $request->validated();

        $result = $action->execute(
            email:      $data['email'],
            password:   $data['password'],
            deviceName: $data['device_name'] ?? $request->userAgent() ?? 'unknown',
        );

        return response()->json([
            'message' => 'Autenticado com sucesso.',
            'token'   => $result['token'],
            'user'    => UserResource::make($result['user']),
        ]);
    }

    public function logout(Request $request, LogoutAction $action): Response
    {
        $action->execute(
            user:       $request->user(),
            allDevices: $request->boolean('all_devices'),
        );

        return response()->noContent();
    }

    public function me(Request $request): UserResource
    {
        return UserResource::make($request->user());
    }
}
