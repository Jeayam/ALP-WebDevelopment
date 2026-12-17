<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\Teacher\VerifyMaterialRequest;
use App\Models\Material;
use App\Services\MaterialValidationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class MaterialValidationController extends Controller
{
    public function __construct(
        private readonly MaterialValidationService $materialValidationService,
    ) {}

    /**
     * Display the teacher curriculum validator panel.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Material::class);

        $overview = $this->materialValidationService->getMaterialsOverview(
            $request->query('status') ? (string) $request->query('status') : null,
        );

        return view('pages.teacher', $overview);
    }

    /**
     * Update a curriculum material's verification status.
     */
    public function verify(VerifyMaterialRequest $request, Material $material): RedirectResponse
    {
        Gate::authorize('verify', $material);

        /** @var string $status */
        $status = $request->validated('status');

        $updated = $this->materialValidationService->updateVerificationStatus(
            $material,
            $status,
            $request->user(),
        );

        $message = $updated->status === 'verified'
            ? "Materi \"{$updated->title}\" berhasil diverifikasi untuk siswa!"
            : "Status materi \"{$updated->title}\" dikembalikan ke Menunggu Review.";

        return redirect()
            ->route('teacher')
            ->with('status', $message);
    }
}
