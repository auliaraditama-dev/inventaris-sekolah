<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class UserController extends Controller
{
    public function index(Request $request)
    {
        // BASE QUERY
        $query = User::query();

        // FILTER ROLE
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // SEARCH
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        $statsQuery = clone $query;

        $totalUsers = $statsQuery->count();
        $totalAdmins = (clone $statsQuery)->where('role', 'admin')->count();
        $totalStaff = (clone $statsQuery)->where('role', 'staff')->count();
        $totalSiswa = (clone $statsQuery)->where('role', 'siswa')->count();

        $users = $query->orderBy('name')->get();

        if ($request->ajax()) {
            return view('users.index', compact(
                'users',
                'totalUsers',
                'totalAdmins',
                'totalStaff',
                'totalSiswa'
            ))->render();
        }

        // NORMAL VIEW
        return view('users.index', compact(
            'users',
            'totalUsers',
            'totalAdmins',
            'totalStaff',
            'totalSiswa'
        ));
    }
    
    public function update(Request $request, User $user)
    {
        // VALIDASI
        $request->validate([
            'role' => 'required|in:admin,staff,siswa',
        ]);

        // UPDATE DATA
        $user->update([
            'role' => $request->role,
        ]);

        // CLEAR CACHE (AMAN)
        Cache::flush();

        return redirect()->route('users.index')
            ->with('success', "Role user {$user->name} berhasil diperbarui.");
    }

    public function destroy(User $user)
    {
        $userName = $user->name;

        // DELETE
        $user->delete();

        // CLEAR CACHE
        Cache::flush();

        return redirect()->route('users.index')
            ->with('success', "User {$userName} berhasil dihapus.");
    }
}
