<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
    use App\Models\User;

use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
public function showPerms()
{
    $users = User::all();

    return view('auth.perms', compact('users'));
}
public function showRolePage()
{
    $users = User::all();

    return view('users.roles', compact('users'));
} 
public function updateRole(Request $request)
{
    $validated = $request->validate([
        'user_id' => 'required|exists:users,id',
        'role' => 'required|in:admin,verzorger,bezoeker',
    ]);

    $user = User::findOrFail($validated['user_id']);

    $user->role = $validated['role'];
    $user->save();

    return redirect()->route('login')
        ->with('success', 'Rol bijgewerkt voor ' . $user->email);
}


public function showRegister()
{
    return view('auth.register');
}

public function register(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:1',
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
    ]);

    Auth::login($user);

    return redirect('/');
}
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Onjuiste inloggegevens.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('verblijven.index'));
    }

    public function loginAsGuest(Request $request)
    {
        $guestEmail = 'bezoeker@example.com';
        $guestPassword = 'password';

        $credentials = [
            'email' => $guestEmail,
            'password' => $guestPassword
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('verblijven.index'));
        }

        return redirect()->back()->with('error', 'Kon niet inloggen als gast.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
