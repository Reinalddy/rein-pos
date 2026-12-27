<?php

namespace App\Http\Middleware;

use App\Models\Branch;
use App\Services\BranchContextService;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user()?->loadMissing('role');
        $branchContext = app(BranchContextService::class);
        $activeBranchId = $user ? $branchContext->resolveActiveBranchId($request) : null;
        $branches = $user
            ? Branch::query()->where('is_active', true)->orderBy('id')->get(['id', 'code', 'name'])
            : collect();
        $activeBranch = $branches->firstWhere('id', $activeBranchId);

        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'auth' => [
                'user' => $user,
                'role' => $user?->role?->slug,
                'roleName' => $user?->role?->name ?? 'Kasir',
                'permissions' => $user ? $user->permissionSlugs() : [],
                'canSwitchBranch' => $user !== null && $user->branch_id === null,
                'activeBranch' => $activeBranch ? [
                    'id' => $activeBranch->id,
                    'code' => $activeBranch->code,
                    'name' => $activeBranch->name,
                ] : null,
                'branches' => $branches->map(fn (Branch $b) => [
                    'id' => $b->id,
                    'code' => $b->code,
                    'name' => $b->name,
                ])->values()->all(),
            ],
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
        ];
    }
}
