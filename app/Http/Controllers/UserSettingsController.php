<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserSettingsController extends Controller
{
    public function updateProfilePhoto(Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user && $user->account_type !== 'admin', 403);

        $validated = $request->validateWithBag(
            'profilePhoto',
            [
                'photo' => ['required', 'image', 'max:15360'],
            ],
            [
                'photo.required' => 'Please choose a profile picture first.',
                'photo.image' => 'The selected file must be an image.',
                'photo.max' => 'The profile picture must be 15 MB or smaller.',
            ],
        );

        if ($user->profile_photo_path) {
            $existingPhotoPath = public_path($user->profile_photo_path);

            if (is_file($existingPhotoPath)) {
                unlink($existingPhotoPath);
            }
        }

        $directory = public_path('profile-photos');

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $file = $validated['photo'];
        $filename = Str::uuid()->toString().'.'.$file->getClientOriginalExtension();
        $file->move($directory, $filename);

        $user->forceFill([
            'profile_photo_path' => 'profile-photos/'.$filename,
        ])->save();

        return redirect()
            ->route('user.settings')
            ->with('status', 'Profile picture updated successfully.');
    }

    public function updateUsername(Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user && $user->account_type !== 'admin', 403);

        $validated = $request->validateWithBag(
            'username',
            [
                'username' => [
                    'required',
                    'string',
                    'max:255',
                    'regex:/^[A-Za-z0-9._-]+$/',
                    Rule::unique('users', 'username')->ignore($user->id),
                ],
            ],
            [
                'username.required' => 'Please enter a username.',
                'username.regex' => 'The username may only contain letters, numbers, dots, dashes, and underscores.',
                'username.unique' => 'That username is already being used.',
            ],
        );

        $user->forceFill([
            'username' => $validated['username'],
        ])->save();

        return redirect()
            ->route('user.settings')
            ->with('status', 'Username updated successfully.');
    }
}
