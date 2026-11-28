<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users.index', ['users' => User::latest()->paginate(30)]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required|max:255', 'email' => 'required|email|unique:users,email', 'password' => 'required|min:10', 'role' => 'required|in:super_admin,admin_humas,admin_ppid,operator,viewer']);
        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = true;
        User::create($data);

        return back()->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate(['name' => 'required|max:255', 'email' => 'required|email|unique:users,email,'.$user->id, 'role' => 'required|in:super_admin,admin_humas,admin_ppid,operator,viewer', 'is_active' => 'boolean', 'password' => 'nullable|min:10']);
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $user->update($data);

        return back()->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return back()->with('success', 'Pengguna dihapus.');
    }
}
