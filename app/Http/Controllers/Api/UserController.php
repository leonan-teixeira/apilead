<?php

namespace App\Http\Controllers\Api;

use App\Actions\User\CreateUserAction;
use App\Actions\User\DeleteUserAction;
use App\Actions\User\ListUsersAction;
use App\Actions\User\ShowUserAction;
use App\Actions\User\UpdateUserAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class UserController extends Controller
{
    public function index(Request $request, ListUsersAction $action): AnonymousResourceCollection
    {
        $perPage = (int) $request->query('per_page', 15);

        return UserResource::collection($action->execute($perPage));
    }

    public function store(StoreUserRequest $request, CreateUserAction $action): JsonResponse
    {
        $user = $action->execute($request->validated());

        return UserResource::make($user)
            ->additional(['message' => 'Usuário criado com sucesso.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(User $user, ShowUserAction $action): UserResource
    {
        return UserResource::make($action->execute($user));
    }

    public function update(UpdateUserRequest $request, User $user, UpdateUserAction $action): UserResource
    {
        return UserResource::make($action->execute($user, $request->validated()))
            ->additional(['message' => 'Usuário atualizado com sucesso.']);
    }

    public function destroy(User $user, DeleteUserAction $action): Response
    {
        $action->execute($user);

        return response()->noContent();
    }
}
