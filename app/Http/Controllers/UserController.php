<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;

        // This will automatically authorize index, create, store, edit, update, destroy
        $this->authorizeResource(User::class, 'user');
    }

    public function index(Request $request)
    {
        $searchTerm = $request->input('search');
        $users = $this->userService->getUsers($searchTerm);

        return inertia('Users/Index', compact('users', 'searchTerm'));
    }

    public function create()
    {
        return inertia('Users/Create');
    }

    public function store(StoreUserRequest $request)
    {
        $userData = $request->validated();
        try {
            DB::beginTransaction();
            $this->userService->createUser($userData);
            DB::commit();

            return redirect()
                ->route('users.index')
                ->with('message', 'User created successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors([
                'general' => 'Something went wrong while creating the user.',
            ]);
        }
    }

    public function edit(User $user)
    {
        return inertia('Users/Edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $userData = $request->validated();

        try {
            DB::beginTransaction();
            $this->userService->updateUser($user, $userData);
            DB::commit();

            return redirect()
                ->route('users.index')
                ->with('message', 'User updated successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withErrors([
                'general' => 'Something went wrong while updating the user.',
            ]);
        }
    }

    public function destroy(User $user)
    {
        $this->userService->deleteUser($user);

        return redirect()
            ->route('users.index')
            ->with('message', 'User deleted successfully.');
    }
}
