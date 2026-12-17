<?php

namespace App\Http\Controllers;

use App\Http\Requests\Catalog\BookFilterRequest;
use App\Services\BookCatalogService;
use App\Services\ProfileService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class StudyController extends Controller
{
    public function __construct(
        private readonly BookCatalogService $bookCatalogService,
        private readonly ProfileService $profileService,
    ) {}

    /**
     * Display the public landing page.
     */
    public function landing(): View
    {
        return view('pages.landing');
    }

    /**
     * Display the child home dashboard with book search/topic filters.
     */
    public function home(BookFilterRequest $request): View
    {
        /** @var array{q?: string|null, topic?: string|null} $filters */
        $filters = $request->validated();
        $profile = $this->profileService->getProfileData($request->user(), $request->session());

        return view('pages.home', [
            'profile' => $profile,
            'books' => $this->bookCatalogService->getHomeBooks($filters['q'] ?? null, $filters['topic'] ?? null),
            'searchQuery' => (string) ($filters['q'] ?? ''),
            'activeTopic' => (string) ($filters['topic'] ?? 'all'),
        ]);
    }

    /**
     * Display the child's saved and recently read books.
     */
    public function myBooks(Request $request): View
    {
        return view('pages.my-books', [
            'profile' => $this->profileService->getProfileData($request->user(), $request->session()),
            'progressBooks' => $this->bookCatalogService->getBookProgressList(includeFifthBook: true),
        ]);
    }

    /**
     * Display the badges and star achievements page.
     */
    public function badges(Request $request): View
    {
        $profile = $this->profileService->getProfileData($request->user(), $request->session());

        return view('pages.badges', [
            'profile' => $profile,
            'medals' => $this->bookCatalogService->getBadges($profile['stars']),
            'progressBooks' => $this->bookCatalogService->getBookProgressList(includeFifthBook: false),
        ]);
    }

    /**
     * Display the interactive learning guide for children and parents.
     */
    public function guide(Request $request): View
    {
        return view('pages.guide', [
            'profile' => $this->profileService->getProfileData($request->user(), $request->session()),
            'guideSections' => $this->bookCatalogService->getGuideSections(),
        ]);
    }

    /**
     * Display standalone book preview overlay page.
     */
    public function bookPreview(): View
    {
        return view('pages.book-preview');
    }

    /**
     * Display standalone sidebar menu overlay page.
     */
    public function sidebar(Request $request): View
    {
        return view('pages.sidebar', [
            'profile' => $this->profileService->getProfileData($request->user(), $request->session()),
        ]);
    }
}
