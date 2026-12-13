<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{
    public function index()
    {
        $users = User::orderBy('id', 'ASC')->paginate(10);
        return view('backend.users.index')->with('users', $users);
    }

    public function create()
    {
        return view('backend.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,user',
            'status' => 'required|in:active,inactive',
            'photo' => 'nullable|string|max:255',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $status = User::create($validated);

        request()->session()->flash(
            $status ? 'success' : 'error',
            $status ? 'User added successfully.' : 'Error occurred while adding user.'
        );

        return redirect()->route('users.index');
    }

    public function show($id)
    {
        return redirect()->route('users.index');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('backend.users.edit')->with('user', $user);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:admin,user',
            'status' => 'required|in:active,inactive',
            'photo' => 'nullable|string|max:255',
        ]);

        if ((int) $user->id === (int) auth()->id()) {
            if ($validated['role'] !== 'admin' || $validated['status'] !== 'active') {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'You cannot demote or deactivate your own administrator account.');
            }
        }

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $status = $user->fill($validated)->save();
        request()->session()->flash(
            $status ? 'success' : 'error',
            $status ? 'User updated successfully.' : 'Error occurred while updating user.'
        );

        return redirect()->route('users.index');
    }

    public function destroy($id)
    {
        $target = User::findOrFail($id);

        if ((int) $target->id === (int) auth()->id()) {
            return redirect()->route('users.index')
                ->with('error', 'You cannot delete your own signed-in administrator account.');
        }

        $status = $target->delete();
        request()->session()->flash(
            $status ? 'success' : 'error',
            $status ? 'User deleted successfully.' : 'Error occurred while deleting user.'
        );

        return redirect()->route('users.index');
    }
}
