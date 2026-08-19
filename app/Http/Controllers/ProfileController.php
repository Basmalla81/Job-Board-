<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request): RedirectResponse
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email,' . $request->user()->id,
        'age' => 'nullable|integer',
        'job_title' => 'nullable|string|max:255',
        'bio' => 'nullable|string',
        'phone' => 'nullable|string|max:20',
        'skills' => 'nullable|string',
        'image' => 'nullable|image|max:2048',
        'resume' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
    ]);

    $user = $request->user();
    $user->fill($request->only(['name', 'email', 'age', 'job_title', 'bio', 'phone', 'skills']));

    if ($user->isDirty('email')) {
        $user->email_verified_at = null;
    }

    if ($request->hasFile('image')) {
        $user->image = $request->file('image')->store('profile-images', 'public');
    }

    if ($request->hasFile('resume')) {
        $user->resume = $request->file('resume')->store('resumes', 'public');
    }

    $user->save();

    return Redirect::route('profile.edit')->with('status', 'profile-updated');
}

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
