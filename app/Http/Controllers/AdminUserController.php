<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index()
    {
        // On filtre pour ne garder que les clients (on cache les admins)
        $users = User::where('role', 'client')
                     ->latest()
                     ->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function destroy(User $user)
    {
        // Sécurité supplémentaire : on vérifie que l'utilisateur à supprimer n'est pas un admin
        if ($user->role === 'admin') {
            return back()->with('error', 'Impossible de supprimer un compte administrateur.');
        }

        $user->delete();
        return back()->with('success', 'Utilisateur supprimé avec succès.');
    }
}