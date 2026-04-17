<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function users(Request $request)
    {
        $limit = $request->input('per_page', 10);
        $search = $request->input('search');

        $ownersQuery = User::where('role', 'owner');
        $rentersQuery = User::where('role', 'penyewa');

        if ($search) {
            $ownersQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%");
            });
            $rentersQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Note: Managing two paginated lists on one page is tricky without custom query params (e.g. page_owners, page_renters).
        // For simplicity now, we rely on them reacting to the generic 'page' if we didn't customize, 
        // but below we use custom page names 'owners_page' and 'renters_page'.

        $owners = $ownersQuery->latest()->paginate($limit, ['*'], 'owners_page');
        $renters = $rentersQuery->latest()->paginate($limit, ['*'], 'renters_page');

        return view('admin.users', compact('owners', 'renters'));
    }

    public function updateUserRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:admin,owner,penyewa',
        ]);

        $user->update(['role' => $request->role]);

        return redirect()->back()->with('status', 'Role pengguna berhasil diperbarui!');
    }
}
