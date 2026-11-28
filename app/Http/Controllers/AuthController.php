<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showTenantLogin()
    {
        return view('auth.tenant-login');
    }

    public function showOwnerLogin()
    {
        return view('auth.owner-login');
    }

    public function tenantLogin(Request $request)
    {
        $data = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Tenants may sign in with their email or their tenant ID (e.g. TBH-0001).
        $field = filter_var($data['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'tenant_code';
        $value = $field === 'tenant_code' ? strtoupper(trim($data['login'])) : trim($data['login']);

        return $this->attempt($request, [$field => $value, 'password' => $data['password']], User::ROLE_TENANT, 'login');
    }

    public function ownerLogin(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        return $this->attempt($request, $data, User::ROLE_OWNER, 'email');
    }

    private function attempt(Request $request, array $credentials, string $role, string $errorField)
    {
        if (! Auth::attempt($credentials + ['role' => $role], $request->boolean('remember'))) {
            $other = $role === User::ROLE_TENANT ? User::ROLE_OWNER : User::ROLE_TENANT;
            $message = Auth::validate($credentials + ['role' => $other])
                ? ($role === User::ROLE_TENANT ? 'This is an owner account. Please use the Owner / Admin login.' : 'This is a tenant account. Please use the tenant login.')
                : 'These details do not match our records.';

            throw ValidationException::withMessages([$errorField => $message]);
        }

        $request->session()->regenerate();
        $user = $request->user();

        if ($user->isTenant() && ! $user->activeTenancy) {
            // Past tenants can still log in to read their history.
            session()->flash('error', 'Your stay has ended. You can still view your past rental records.');
        }

        if ($user->must_change_password) {
            return redirect()->route('password.edit');
        }

        return redirect()->intended($user->isOwner() ? route('owner.dashboard') : route('tenant.dashboard'));
    }

    public function logout(Request $request)
    {
        $wasOwner = $request->user()?->isOwner();

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($wasOwner ? 'owner.login' : 'login')->with('success', 'You have been logged out.');
    }
}
