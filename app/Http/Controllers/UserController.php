<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

/**
 * Admin-only: create login accounts for staff or customers.
 */
class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('level')->orderBy('name')->get();

        return view('user.index', compact('users'));
    }

    public function create()
    {
        return view('user.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:tblUser,username',
            'phone' => 'nullable|string|max:30',
            'email' => 'required|email|unique:tblUser,email',
            'password' => 'required|string|min:4|confirmed',
            'level' => 'required|in:admin,sales,customer,manager',
            'picture' => 'nullable|image|max:2048',
        ]);

        $pictureName = null;
        if ($request->hasFile('picture')) {
            $dir = public_path('img/Users');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $pictureName = time().'.'.$request->picture->extension();
            $request->picture->move($dir, $pictureName);
        }

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'],
            'pass' => $validated['password'],
            'picture' => $pictureName,
            'level' => $validated['level'],
        ]);

        return redirect()->route('user.index')
            ->with('success', 'Login account created for "'.$validated['username'].'" ('.$validated['level'].'). They can sign in now.');
    }

    public function edit(User $user)
    {
        return view('user.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        // Empty password = keep the same password (do not validate / re-hash)
        $passwordInput = $request->input('password');
        $keepPassword = $passwordInput === null || trim((string) $passwordInput) === '';

        if ($keepPassword) {
            $request->merge([
                'password' => null,
                'password_confirmation' => null,
            ]);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'max:100',
                Rule::unique('tblUser', 'username')->ignore($user->ID, 'ID'),
            ],
            'phone' => 'nullable|string|max:30',
            'email' => [
                'required',
                'email',
                Rule::unique('tblUser', 'email')->ignore($user->ID, 'ID'),
            ],
            // Only required when admin types a new password
            'password' => $keepPassword
                ? ['nullable']
                : ['required', 'string', 'min:4', 'confirmed'],
            'level' => 'required|in:admin,sales,customer,manager',
            'picture' => 'nullable|image|max:2048',
        ], [
            'password.confirmed' => 'Password confirmation does not match.',
            'password.min' => 'Password must be at least 4 characters.',
        ]);

        // Prevent admin from locking themselves out of admin role
        if ((int) $user->ID === (int) Auth::id() && $validated['level'] !== 'admin') {
            return back()
                ->withInput()
                ->withErrors(['level' => 'You cannot remove your own admin level.']);
        }

        $data = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'],
            'level' => $validated['level'],
        ];

        // Update password only when admin entered a new one
        if (! $keepPassword) {
            $data['pass'] = $validated['password']; // model cast hashes it
        }

        if ($request->hasFile('picture')) {
            if ($user->picture) {
                $old = public_path('img/Users/'.$user->picture);
                if (File::exists($old)) {
                    File::delete($old);
                }
            }
            $dir = public_path('img/Users');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $pictureName = time().'.'.$request->picture->extension();
            $request->picture->move($dir, $pictureName);
            $data['picture'] = $pictureName;
        }

        $user->update($data);

        $msg = $keepPassword
            ? 'User account updated successfully. Password was kept the same.'
            : 'User account updated successfully. Password was changed.';

        return redirect()->route('user.index')->with('success', $msg);
    }

    public function destroy(User $user)
    {
        if ((int) $user->ID === (int) Auth::id()) {
            return back()->withErrors(['error' => 'You cannot delete your own account.']);
        }

        if ($user->picture) {
            $path = public_path('img/Users/'.$user->picture);
            if (File::exists($path)) {
                File::delete($path);
            }
        }

        $user->delete();

        return redirect()->route('user.index')
            ->with('success', 'User account deleted.');
    }
}
