<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Services\UserRbacService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class UserRbacController extends Controller
{
    public function __construct(
        private readonly UserRbacService $rbacService,
    ) {}

    public function storeUser(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:6'],
            'roleId' => ['required', 'integer', 'exists:roles,id'],
            'branchId' => ['nullable', 'integer', 'exists:branches,id'],
            'isActive' => ['required', 'boolean'],
        ]);

        DB::beginTransaction();

        try {
            $this->rbacService->createUser($data);

            DB::commit();

            return back()->with('success', 'Pengguna berhasil ditambahkan');
        } catch (Throwable $e) {
            DB::rollBack();

            Log::error('UserRbacController@storeUser failed', [
                'actor_id' => $request->user()?->id,
                'email' => $data['email'],
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors(['server' => 'Gagal menambahkan pengguna baru.']);
        }
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:6'],
            'roleId' => ['required', 'integer', 'exists:roles,id'],
            'branchId' => ['nullable', 'integer', 'exists:branches,id'],
            'isActive' => ['required', 'boolean'],
        ]);

        DB::beginTransaction();

        try {
            $this->rbacService->updateUser($user, $data);

            DB::commit();

            return back()->with('success', 'Data pengguna berhasil diperbarui');
        } catch (Throwable $e) {
            DB::rollBack();

            Log::error('UserRbacController@updateUser failed', [
                'actor_id' => $request->user()?->id,
                'target_user_id' => $user->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors(['server' => 'Gagal memperbarui data pengguna.']);
        }
    }

    public function destroyUser(Request $request, User $user): RedirectResponse
    {
        if ($request->user()?->id === $user->id) {
            return back()->withErrors(['server' => 'Anda tidak dapat menghapus akun sendiri.']);
        }

        DB::beginTransaction();

        try {
            $user->delete();

            DB::commit();

            return back()->with('success', 'Pengguna berhasil dihapus');
        } catch (Throwable $e) {
            DB::rollBack();

            Log::error('UserRbacController@destroyUser failed', [
                'actor_id' => $request->user()?->id,
                'target_user_id' => $user->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors(['server' => 'Gagal menghapus pengguna.']);
        }
    }

    public function updateRolePermissions(Request $request, Role $role): RedirectResponse
    {
        $data = $request->validate([
            'permissions' => ['required', 'array'],
            'permissions.*' => ['string', 'exists:permissions,slug'],
        ]);

        DB::beginTransaction();

        try {
            $this->rbacService->syncRolePermissions($role, $data['permissions']);

            DB::commit();

            return back()->with('success', "Permission role {$role->name} berhasil diperbarui");
        } catch (Throwable $e) {
            DB::rollBack();

            Log::error('UserRbacController@updateRolePermissions failed', [
                'actor_id' => $request->user()?->id,
                'role_id' => $role->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors(['server' => 'Gagal memperbarui permission role.']);
        }
    }

    public function storeRole(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:255'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,slug'],
        ]);

        DB::beginTransaction();

        try {
            $this->rbacService->createRole($data);

            DB::commit();

            return back()->with('success', 'Role baru berhasil ditambahkan');
        } catch (ValidationException $e) {
            DB::rollBack();

            throw $e;
        } catch (Throwable $e) {
            DB::rollBack();

            Log::error('UserRbacController@storeRole failed', [
                'actor_id' => $request->user()?->id,
                'payload' => $data,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors(['server' => 'Gagal menambahkan role baru.']);
        }
    }

    public function updateRole(Request $request, Role $role): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        DB::beginTransaction();

        try {
            $this->rbacService->updateRole($role, $data);

            DB::commit();

            return back()->with('success', 'Role berhasil diperbarui');
        } catch (ValidationException $e) {
            DB::rollBack();

            throw $e;
        } catch (Throwable $e) {
            DB::rollBack();

            Log::error('UserRbacController@updateRole failed', [
                'actor_id' => $request->user()?->id,
                'role_id' => $role->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors(['server' => 'Gagal memperbarui role.']);
        }
    }

    public function destroyRole(Request $request, Role $role): RedirectResponse
    {
        DB::beginTransaction();

        try {
            $this->rbacService->deleteRole($role);

            DB::commit();

            return back()->with('success', 'Role berhasil dihapus');
        } catch (ValidationException $e) {
            DB::rollBack();

            throw $e;
        } catch (Throwable $e) {
            DB::rollBack();

            Log::error('UserRbacController@destroyRole failed', [
                'actor_id' => $request->user()?->id,
                'role_id' => $role->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors(['server' => 'Gagal menghapus role.']);
        }
    }
}
