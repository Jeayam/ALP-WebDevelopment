<?php

namespace App\Services;

use App\Models\Material;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class MaterialValidationService
{
    /**
     * Retrieve curriculum draft materials and summary counts for the teacher dashboard.
     *
     * @return array{
     *     materials: Collection<int, Material>,
     *     counts: array{all: int, pending: int, verified: int},
     *     activeStatus: string
     * }
     */
    public function getMaterialsOverview(?string $statusFilter = null): array
    {
        $allMaterials = Material::query()
            ->with('verifier')
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->orderBy('id')
            ->get();

        $activeStatus = in_array($statusFilter, ['pending', 'verified'], true) ? $statusFilter : 'all';

        return [
            'materials' => $allMaterials,
            'counts' => [
                'all' => $allMaterials->count(),
                'pending' => $allMaterials->where('status', 'pending')->count(),
                'verified' => $allMaterials->where('status', 'verified')->count(),
            ],
            'activeStatus' => $activeStatus,
        ];
    }

    /**
     * Update verification status of a curriculum material and record the verifier.
     */
    public function updateVerificationStatus(Material $material, string $status, User $teacher): Material
    {
        $isVerified = $status === 'verified';

        $material->update([
            'status' => $status,
            'verified_by' => $isVerified ? $teacher->id : null,
            'verified_at' => $isVerified ? now() : null,
        ]);

        return $material->fresh() ?? $material;
    }
}
