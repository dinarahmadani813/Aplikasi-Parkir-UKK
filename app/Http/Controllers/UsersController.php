<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // typo: app\Models → App\Models (huruf besar A)
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{
    public function index()
    {
        $users = User::where("id", "!=", Auth::user()->id)->paginate(10); // spasi Auth::user () → Auth::user()
        return view('admin.users.index', [
            'users' => $users
        ]);
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,petugas,owner',
        ]);

        try {
            $data = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => $validated['role'],
                'password' => Hash::make($validated['password']),
            ]);

            return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->route('admin.users.index')->with('error', 'User gagal ditambahkan.'); // typo: eror → error, pesan seharusnya "gagal"
        }
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.update', [
            'user' => $user
        ]);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:users,email,' . $id,
            'password' => 'sometimes|string|min:8',
            'role' => 'sometimes|in:admin,petugas,owner',
        ]);

        try {
            $data = User::findOrFail($id);
            $validated['password'] = isset($validated['password']) ? Hash::make($validated['password']) : $data->password;
            $data->update($validated);
            return redirect()->route('admin.users.index')->with('success', 'User berhasil diperbarui'); // typo: succes → success
        } catch (\Exception $e) {
            return redirect()->route('admin.users.index')->with('error', 'Terjadi kesalahan saat memperbarui'); // typo: eror → error
        }
    }

    public function destroy(string $id)
    {
        $data = User::findOrFail($id);
        try {
            $data->delete();
            return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus.'); // typo: success, → success (hapus koma)
        } catch (\Exception $e) {
            return redirect()->route('admin.users.index')->with('error', 'Terjadi kesalahan saat menghapus User.'); // typo: eror, → error
        }
    }
}