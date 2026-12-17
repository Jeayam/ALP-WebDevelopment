<?php

namespace App\Http\Controllers;

use App\Http\Requests\Quiz\SubmitQuizRequest;
use App\Services\ProfileService;
use App\Services\QuizService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function __construct(
        private readonly QuizService $quizService,
        private readonly ProfileService $profileService,
    ) {}

    /**
     * Display the visual quiz page.
     */
    public function show(): View
    {
        return view('pages.quiz', [
            'quiz' => $this->quizService->getQuizData(),
        ]);
    }

    /**
     * Process the submitted quiz answer and redirect to chapter completion.
     */
    public function submit(SubmitQuizRequest $request): RedirectResponse
    {
        /** @var string $selected */
        $selected = $request->validated('selected_option');

        $this->quizService->evaluateSubmission($selected, $request->user(), $request->session());

        return redirect()->route('finished');
    }

    /**
     * Display the chapter completion celebration screen.
     */
    public function finished(Request $request): View
    {
        /** @var array{selected: string, is_correct: bool, reward_stars: int}|null $quizResult */
        $quizResult = $request->session()->get('last_quiz_result');

        return view('pages.finished', [
            'profile' => $this->profileService->getProfileData($request->user(), $request->session()),
            'rewardStars' => $quizResult['reward_stars'] ?? 20,
        ]);
    }
}
