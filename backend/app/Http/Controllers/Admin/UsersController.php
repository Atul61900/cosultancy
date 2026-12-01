<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    /**
     * Display a listing of all registered users.
     */
    public function index(): JsonResponse
    {
        return response()->json(User::query()->orderBy('created_at')->get());
    }

    /**
     * Store a newly created user.
     */
    public function store(StoreUserRequest $request): JsonResponse
    {
        $user = User::query()->create($request->payload());

        return response()->json($user, 201);
    }

    /**
     * Display the specified user.
     */
    public function show(User $user): JsonResponse
    {
        return response()->json($user);
    }

    /**
     * Update the specified user.
     */
    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        $data = $request->payload();
        $role = (string) ($data['role'] ?? $user->role);

        // Mirror the administration panel rules: an administrator can neither
        // demote themselves nor remove the last remaining administrator.
        if ($user->is($request->user('sanctum')) && $role !== User::ROLE_ADMIN) {
            return response()->json(['message' => 'You cannot remove your own administrator role.'], 422);
        }

        if ($user->isAdmin() && $role !== User::ROLE_ADMIN && User::query()->admins()->count() <= 1) {
            return response()->json(['message' => 'At least one administrator must remain.'], 422);
        }

        $user->update($data);

        return response()->json($user->fresh());
    }

    /**
     * Remove the specified user, protecting the currently signed-in admin.
     */
    public function destroy(User $user, Request $request): JsonResponse
    {
        if ($user->is($request->user('sanctum'))) {
            return response()->json(['message' => 'You cannot delete your own account.'], 422);
        }

        if ($user->isAdmin() && User::query()->admins()->count() <= 1) {
            return response()->json(['message' => 'At least one administrator must remain.'], 422);
        }

        $user->delete();

        return response()->json(['message' => 'User deleted.']);
    }
}
