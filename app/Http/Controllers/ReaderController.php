<?php

namespace App\Http\Controllers;

use App\Http\Requests\Reader\ReaderPageRequest;
use App\Services\ReaderService;
use Illuminate\Contracts\View\View;

class ReaderController extends Controller
{
    public function __construct(
        private readonly ReaderService $readerService,
    ) {}

    /**
     * Display the interactive multi-page visual story reader.
     */
    public function show(ReaderPageRequest $request): View
    {
        $requestedPage = $request->validated('page');

        return view('pages.reader', $this->readerService->getReaderPayload(
            $requestedPage !== null ? (int) $requestedPage : null,
        ));
    }

    /**
     * Display standalone 3-step visual explanation modal page.
     */
    public function visualExplanation(): View
    {
        return view('pages.visual-explanation');
    }
}
