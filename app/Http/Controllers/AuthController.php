<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Case-insensitive username match
        $user = User::whereRaw('LOWER(username) = ?', [strtolower($credentials['username'])])->first();

        if (! $user) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Invalid username or password.']);
        }

        $rawPass = $user->getRawOriginal('pass');
        $plain = $credentials['password'];
        $valid = false;
        $needsRehash = false;

        if (is_string($rawPass) && str_starts_with($rawPass, '$2y$')) {
            // Already bcrypt hashed
            $valid = Hash::check($plain, $rawPass);
            $needsRehash = $valid && Hash::needsRehash($rawPass);
        } elseif (is_string($rawPass) && hash_equals((string) $rawPass, $plain)) {
            // Legacy plain-text password in database
            $valid = true;
            $needsRehash = true;
        }

        if (! $valid) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Invalid username or password.']);
        }

        // Upgrade plain-text (or old hash) to bcrypt — write raw so cast does not double-hash
        if ($needsRehash) {
            DB::table('tblUser')
                ->where('ID', $user->ID)
                ->update(['pass' => Hash::make($plain)]);
            $user->refresh();
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Welcome back, '.$user->name.'!');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.register');
    }

    /**
     * Public register: always creates level = customer only.
     * Staff accounts (admin/sales/manager) must be created by an admin.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:tblUser,username',
            'email' => 'required|email|unique:tblUser,email',
            'phone' => 'nullable|string|max:30',
            'password' => 'required|string|min:4|confirmed',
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

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'pass' => $validated['password'], // model cast hashes it
            'picture' => $pictureName,
            'level' => 'customer',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Account created as Customer. Welcome to Dream Shop!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'You have been logged out.');
    }

    /**
     * Forgot password form — customers only.
     */
    public function showForgotPassword()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.forgot-password');
    }

    /**
     * Check email in tblUser (customer + admin only, no Google/email verify — for testing).
     * Correct email → message + go to new password form.
     * Incorrect email → show error on forgot page.
     */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $email = strtolower(trim($request->email));

        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        // Email not in table
        if (! $user) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email is incorrect.']);
        }

        // Only customer and admin can reset password this way
        if (! $user->isCustomer() && ! $user->isAdmin()) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Password reset is only for customer and admin accounts.',
                ]);
        }

        // Email is correct — create token and open new password form (no Google / mail)
        $plainToken = Str::random(64);

        DB::table('tbl_password_reset')->where('email', $user->email)->delete();

        DB::table('tbl_password_reset')->insert([
            'email' => $user->email,
            'token' => Hash::make($plainToken),
            'created_at' => now(),
        ]);

        return redirect()
            ->route('password.reset', ['token' => $plainToken, 'email' => $user->email])
            ->with('success', 'Email is correct. Please enter your new password.');
    }

    /**
     * Show form to set a new password (token + email).
     */
    public function showResetPassword(Request $request, string $token)
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', old('email')),
        ]);
    }

    /**
     * Save new password for a customer account only.
     */
    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'token' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:4|confirmed',
        ]);

        $email = strtolower(trim($validated['email']));

        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if (! $user || (! $user->isCustomer() && ! $user->isAdmin())) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Password reset is only for customer and admin accounts.']);
        }

        $record = DB::table('tbl_password_reset')
            ->whereRaw('LOWER(email) = ?', [$email])
            ->first();

        if (! $record || ! Hash::check($validated['token'], $record->token)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'This reset link is invalid or has expired. Please request a new one.']);
        }

        // Tokens expire after 60 minutes
        $createdAt = \Carbon\Carbon::parse($record->created_at);
        if ($createdAt->addMinutes(60)->isPast()) {
            DB::table('tbl_password_reset')->where('email', $record->email)->delete();

            return redirect()
                ->route('password.request')
                ->withErrors(['email' => 'This reset link has expired. Please request a new one.']);
        }

        // Write raw hash so the "hashed" cast does not double-hash
        DB::table('tblUser')
            ->where('ID', $user->ID)
            ->update(['pass' => Hash::make($validated['password'])]);

        DB::table('tbl_password_reset')->where('email', $record->email)->delete();

        return redirect()
            ->route('login')
            ->with('success', 'Your password has been reset. You can log in with your new password.');
    }
}
