<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', User::class);
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    public function show(User $user): View
    {
        Gate::authorize('view', $user);
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user): View
    {
        Gate::authorize('update', $user);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        Gate::authorize('update', $user);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'professional_url' => 'nullable|url|max:255',
            'is_admin' => 'boolean'
        ]);

        $user->update($validated);
        
        return redirect()->route('admin.users.index')->with('success', 'Usuario actualizado correctamente');
    }

    public function destroy(User $user)
    {
        Gate::authorize('delete', $user);
        
        // Eliminar foto de perfil si existe
        if ($user->photo_path && Storage::exists('public/' . $user->photo_path)) {
            Storage::delete('public/' . $user->photo_path);
        }
        
        $user->delete();
        
        return redirect()->route('admin.users.index')->with('success', 'Usuario eliminado correctamente');
    }
}