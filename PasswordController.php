<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\UpdatePasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PasswordController extends Controller
{
    /**
     * Display the change password view.
     */
    public function edit(): View
    {
        return view('auth.change-password');
    }

    /**
     * Update the authenticated user's password.
     *
     * Other browsers and devices signed in to this account are logged out.
     */
    public function update(UpdatePasswordRequest $request): RedirectResponse
    {
        $request->user()->update([
            'password' => $request->validated('password'),
        ]);

        Auth::logoutOtherDevices($request->validated('password'));

        return redirect()
            ->route('password.edit')
            ->with('success', 'Your password has been changed.');
    }
}
