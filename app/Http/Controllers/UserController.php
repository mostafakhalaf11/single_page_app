<?php

namespace App\Http\Controllers;

use App\Interfaces\UserInterface;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class UserController extends Controller
{
    protected UserInterface $userInterface;

    public function __construct(UserInterface $userInterface)
    {
        $this->userInterface = $userInterface;

        // This will automatically authorize index, create, store, edit, update, destroy
        $this->authorizeResource(User::class, 'user');
    }

    public function index(Request $request)
    {
        $searchTerm = $request->input('search');
        $users = $this->userInterface->getUsers($searchTerm);

        return inertia('Users/Index', compact('users', 'searchTerm'));
    }

    public function create()
    {
        return inertia('Users/Create');
    }

    public function store(Request $request)
    {
        // ✅ validation OUTSIDE try/catch
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            DB::beginTransaction();

            if ($request->hasFile('avatar')) {
                $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
            }

            $this->userInterface->createUser($data);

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

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            DB::beginTransaction();

            if ($request->hasFile('avatar')) {
                $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
            }

            $this->userInterface->updateUser($user->id, $data);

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
        $this->userInterface->deleteUser($user->id);

        return redirect()
            ->route('users.index')
            ->with('message', 'User deleted successfully.');
    }
}
