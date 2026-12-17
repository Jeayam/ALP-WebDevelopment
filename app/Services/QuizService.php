<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Session\Session;

class QuizService
{
    /**
     * Return active visual quiz question and 2x2 options.
     *
     * @return array{
     *     questionNumber: int,
     *     totalQuestions: int,
     *     prompt: string,
     *     correctOption: string,
     *     defaultSelected: string,
     *     options: list<array{code: string, label: string, image: string, imageAlt: string}>
     * }
     */
    public function getQuizData(): array
    {
        return [
            'questionNumber' => 2,
            'totalQuestions' => 3,
            'prompt' => 'Yuk pilih! Gambar mana yang menunjukkan air menguap naik ke langit?',
            'correctOption' => 'B',
            'defaultSelected' => 'B',
            'options' => [
                [
                    'code' => 'A',
                    'label' => 'Air hujan turun',
                    'image' => (string) config('ceria.images.nusantara'),
                    'imageAlt' => 'Pilihan A air hujan turun',
                ],
                [
                    'code' => 'B',
                    'label' => 'Air laut jadi uap',
                    'image' => (string) config('ceria.images.water-cycle'),
                    'imageAlt' => 'Pilihan B air laut jadi uap dan naik',
                ],
                [
                    'code' => 'C',
                    'label' => 'Uap jadi awan',
                    'image' => (string) config('ceria.images.planets'),
                    'imageAlt' => 'Pilihan C uap berkumpul jadi awan',
                ],
                [
                    'code' => 'D',
                    'label' => 'Air masuk tanah',
                    'image' => (string) config('ceria.images.plant'),
                    'imageAlt' => 'Pilihan D air masuk ke tanah',
                ],
            ],
        ];
    }

    /**
     * Evaluate submitted quiz option and award stars.
     *
     * @return array{selected: string, is_correct: bool, reward_stars: int}
     */
    public function evaluateSubmission(string $selectedOption, ?User $user, Session $session): array
    {
        $quiz = $this->getQuizData();
        $isCorrect = $selectedOption === $quiz['correctOption'];
        $rewardStars = $isCorrect ? 20 : 10;

        if ($user !== null) {
            $user->increment('stars', $rewardStars);
        }

        $result = [
            'selected' => $selectedOption,
            'is_correct' => $isCorrect,
            'reward_stars' => $rewardStars,
        ];

        $session->put('last_quiz_result', $result);

        return $result;
    }
}
