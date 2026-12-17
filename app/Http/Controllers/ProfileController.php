<?php

namespace App\Http\Controllers;

use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Services\ProfileService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ProfileController extends Controller
{
    public function __construct(
        private readonly ProfileService $profileService,
    ) {}

    /**
     * Display the child profile overview page.
     */
    public function show(Request $request): View
    {
        $user = $request->user();

        if ($user !== null) {
            Gate::authorize('view', $user);
        }

        return view('pages.profile', [
            'profile' => $this->profileService->getProfileData($user, $request->session()),
            'topicOptions' => $this->profileService->topicOptions(),
        ]);
    }

    /**
     * Display the edit profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();

        if ($user !== null) {
            Gate::authorize('update', $user);
        }

        return view('pages.profile-edit', [
            'profile' => $this->profileService->getProfileData($user, $request->session()),
            'avatars' => $this->profileService->avatarOptions(),
            'grades' => $this->profileService->gradeOptions(),
            'topicOptions' => $this->profileService->topicOptions(),
        ]);
    }

    /**
     * Update the child profile data.
     */
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();

        if ($user !== null) {
            Gate::authorize('update', $user);
        }

        $updated = $this->profileService->updateProfile(
            $user,
            $request->validated(),
            $request->session(),
        );

        return redirect()
            ->route('profile.edit')
            ->with('status', 'Yeay! Profil berhasil disimpan!')
            ->with('synced_profile', $updated);
    }

    /**
     * Display the parents companion summary page.
     */
    public function parents(Request $request): View
    {
        return view('pages.parents', [
            'profile' => $this->profileService->getProfileData($request->user(), $request->session()),
        ]);
    }
}
