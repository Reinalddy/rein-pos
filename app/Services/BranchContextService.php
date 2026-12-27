<?php

namespace App\Services;

use App\Models\Branch;
use Illuminate\Http\Request;

class BranchContextService
{
    public const SESSION_KEY = 'active_branch_id';

    public function resolveActiveBranchId(Request $request): ?int
    {
        $user = $request->user();

        if ($user && $user->branch_id !== null) {
            return (int) $user->branch_id;
        }

        $sessionBranchId = $request->session()->get(self::SESSION_KEY);
        if ($sessionBranchId && Branch::whereKey($sessionBranchId)->where('is_active', true)->exists()) {
            return (int) $sessionBranchId;
        }

        $defaultId = Branch::query()->where('is_active', true)->orderBy('id')->value('id')
            ?? Branch::query()->orderBy('id')->value('id');

        if ($defaultId) {
            $request->session()->put(self::SESSION_KEY, $defaultId);
        }

        return $defaultId ? (int) $defaultId : null;
    }

    public function switchBranch(Request $request, int $branchId): void
    {
        $request->session()->put(self::SESSION_KEY, $branchId);
    }
}
