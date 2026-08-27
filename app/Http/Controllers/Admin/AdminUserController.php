<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    private function isPrimaryAdmin(User $user): bool
    {
        return $user->id === 1 || $user->email === 'admin@jobtrack.com';
    }

    public function index()
    {
        $users = User::withCount(['jobApplications', 'companies'])->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'is_admin' => 'nullable',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'is_admin' => $request->has('is_admin'),
        ]);

        return redirect()->back()->with('success', 'Pengguna baru berhasil ditambahkan!');
    }

    public function update(Request $request, User $user)
    {
        if ($this->isPrimaryAdmin($user)) {
            return redirect()->back()->with('error', 'Akun Administrator Utama sistem tidak dapat diedit atau diubah.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'is_admin' => 'nullable',
            'password' => 'nullable|string|min:8',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->is_admin = $request->has('is_admin');

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->back()->with('success', "Data pengguna {$user->name} berhasil diperbarui!");
    }

    public function toggleAdmin(User $user)
    {
        if ($this->isPrimaryAdmin($user)) {
            return redirect()->back()->with('error', 'Status role Administrator Utama sistem tidak dapat diubah.');
        }

        $user->update([
            'is_admin' => !$user->is_admin,
        ]);

        return redirect()->back()->with('success', "Status admin pengguna {$user->name} berhasil diperbarui!");
    }

    public function destroy(User $user)
    {
        if ($this->isPrimaryAdmin($user)) {
            return redirect()->back()->with('error', 'Akun Administrator Utama sistem tidak dapat dihapus.');
        }

        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return redirect()->back()->with('success', 'Pengguna berhasil dihapus dari sistem.');
    }
}
