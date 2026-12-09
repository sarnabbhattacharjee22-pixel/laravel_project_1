<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProfileController extends Controller
{
    public function edit(): View
    {
        $user = Auth::user();
        abort_unless($user instanceof User, 403);

        $imagePath = $user->image;
        $coverImageUrl = is_string($imagePath)
            && str_starts_with($imagePath, 'profile-covers/')
            && Storage::disk('local')->exists($imagePath)
                ? route('admin.profile.cover')
                : null;

        return view('backend.profile.index', [
            'user' => $user,
            'coverImageUrl' => $coverImageUrl,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'previous_password' => ['required'],
            'new_password' => ['required', 'same:confirm_password'],
            'confirm_password' => ['required'],
        ]);

        $user = Auth::user();

        if ($user && Hash::check($validated['previous_password'], $user->password)) {
            $user->update([
                'password' => Hash::make($validated['new_password']),
            ]);

            return back()->with('success', 'Your password has been updated successfully.');
        }

        return 'update data';
    }

    public function user_info_update(Request $request): RedirectResponse
    {
        $user = Auth::user();
        abort_unless($user instanceof User, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'max:30',
                'alpha_dash',
                Rule::unique('users', 'username')->ignore($user),
            ],
            'bio' => ['nullable', 'string', 'max:5000'],
            'cover_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $profileData = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'bio' => $validated['bio'] ?? null,
        ];

        if ($request->hasFile('cover_photo')) {
            $imagePath = $request->file('cover_photo')->store('profile-covers', 'local');

            if ($imagePath === false) {
                throw new RuntimeException('Unable to store the uploaded profile cover.');
            }

            $profileData['image'] = $imagePath;
        }

        $user->update($profileData);

        return back()->with('success', 'Your profile information has been updated successfully.');
    }

    public function showCover(): StreamedResponse
    {
        $user = Auth::user();
        abort_unless($user instanceof User, 403);

        $imagePath = $user->image;
        abort_unless(
            is_string($imagePath)
                && str_starts_with($imagePath, 'profile-covers/')
                && Storage::disk('local')->exists($imagePath),
            404
        );

        return Storage::disk('local')->response($imagePath);
    }

    public function user_image_update(Request $request): RedirectResponse
    {
        $request->validate([
            'profile_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'profile_image.required' => 'Please select an image to upload.',
            'profile_image.image' => 'The selected file must be an image.',
            'profile_image.mimes' => 'The profile image must be a file of type: jpg, jpeg, png, webp.',
            'profile_image.max' => 'The profile image must not be greater than 5MB.',
        ]);

        $user = Auth::user();
        abort_unless($user instanceof User, 403);

        $imagePath = $request->file('profile_image')->store('profile-covers', 'local');

        if ($imagePath === false) {
            throw new RuntimeException('Unable to store the uploaded profile image.');
        }

        $user->update([
            'image' => $imagePath,
        ]);

        return back()->with('success', 'Your profile image has been updated successfully.');
    }
}
