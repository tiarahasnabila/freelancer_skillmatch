<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Profile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Display the specified user's profile.
     */
    public function show(Request $request, $id)
    {
        // Ambil user beserta profile dan jobs-nya, filter job jika ada job_id
        $user = User::with(['profile', 'jobs' => function($query) use ($request) {
            $query->with('category');
            if ($request->has('job_id')) {
                $query->where('id', $request->job_id);
            }
        }])->findOrFail($id);

        // Jika user belum punya profile, buat profile kosong
        if (!$user->profile) {
            $user->profile = new Profile([
                'bio' => '',
                // 'skills' => [],
                'skiils'=>'',
                'avatar_url' => null
            ]);
        }

        return view('profile.show', compact('user'));
    }

    /**
     * Show the form for editing current user's profile.
     */
    public function edit()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->load(['profile', 'jobs.category']);

        // Jika user belum punya profile, buat profile kosong
        // if (!$user->profile) {
        //     $user->profile = new Profile([
        //         'bio' => '',
        //         'skills' => [],
        //         'avatar_url' => null
        //     ]);
        // }

        if (!$user->profile) {
    $user->profile()->updateOrCreate(
        ['user_id' => $user->id],
        [
            'bio' => '',
            'skills' => '',
            'avatar_url' => null,
            'achievement' => ''
        ]
    );
    $user->load('profile');
}

        return view('profile.edit', compact('user'));
    }

    /**
     * Show the form for editing specified user's profile (dengan ID).
     */
    public function editWithId($id)
    {
        $user = User::with(['profile', 'jobs.category'])->findOrFail($id);

        // Pastikan user hanya bisa edit profile sendiri (kecuali admin)
        if (Auth::id() !== (int)$id && !$this->isCurrentUserAdmin()) {
            abort(403, 'Unauthorized to edit this profile.');
        }

        // Jika user belum punya profile, buat profile kosong
        if (!$user->profile) {
            $user->profile = new Profile([
                'bio' => '',
                'skills' => [],
                'avatar_url' => null
            ]);
        }

        return view('profile.edit', compact('user'));
    }

    /**
     * Update current user's profile.
     */
    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'bio' => 'nullable|string|max:1000',
            'skills' => 'nullable|string|max:1000',
            'avatar_url' => 'nullable|url|max:255',
            // 'achievement' => 'nullable|string|max:1000'
        ]);

        // Update user data
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // Update atau create profile
        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'bio' => $request->bio,
                'skills' => $request->skills,
                'avatar_url' => $request->avatar_url,
                'achievement' => $request->achievement
            ]
        );

        return redirect()->route('profile.edit')
                        ->with('success', 'Profile updated successfully!');
    }

    /**
     * Update specified user's profile (dengan ID).
     */
    public function updateWithId(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Pastikan user hanya bisa edit profile sendiri (kecuali admin)
        if (Auth::id() !== (int)$id && !$this->isCurrentUserAdmin()) {
            abort(403, 'Unauthorized to edit this profile.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'bio' => 'nullable|string|max:1000',
            'skills' => 'nullable|string|max:1000',
            'avatar_url' => 'nullable|url|max:255',
            'achievement' => 'nullable|string|max:1000'
        ]);

        // Update user data
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // Update atau create profile
        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'bio' => $request->bio,
                'skills' => $request->skills,
                'avatar_url' => $request->avatar_url,
                'achievement' => $request->achievement
            ]
        );

        return redirect()->route('profile.show', $user->id)
                        ->with('success', 'Profile updated successfully!');
    }

    /**
     * Delete current user's profile.
     */
    public function destroy(Request $request)
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Check if current authenticated user is admin
     *
     * @return bool
     */
    private function isCurrentUserAdmin()
    {
        $user = Auth::user();

        if (!$user) {
            return false;
        }

        // Cek berdasarkan kolom 'role' atau daftar email admin
        if ($user->role === 'admin') {
            return true;
        }

        $adminEmails = [
            'admin@gmail.com',
            'admin@freelance.com',
            'superadmin@freelance.com',
        ];
        return in_array($user->email, $adminEmails);
    }
}
