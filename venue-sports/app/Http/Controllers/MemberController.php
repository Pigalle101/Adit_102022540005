<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class MemberController extends Controller
{
    // Semua role: hanya melihat data dirinya sendiri
    public function profile()
    {
        return view('profile', ['data' => Auth::user()]);
    }

    // Admin & staff: daftar member
    public function index()
    {
        return view('admin_dashboard', [
            'memberList' => User::where('role', 'member')->get(),
        ]);
    }

    // Admin & staff: tambah member
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required',
            'email' => 'required|email|unique:users',
            'phone' => 'required',
            'level' => 'required|in:Basic,Gold,VIP',
        ]);

        User::create($validated + [
            'password' => Hash::make('password'),
            'role'     => 'member',
        ]);

        return back()->with('success', 'Member berhasil ditambahkan.');
    }

    // Admin saja: hapus member
    public function destroy(User $user)
    {
        abort_if($user->role !== 'member', 403, 'Hanya akun member yang bisa dihapus.');

        $user->delete();

        return back()->with('success', 'Member berhasil dihapus.');
    }
}