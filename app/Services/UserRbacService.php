<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class UserRbacService
{
    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function listUsers(): Collection
    {
        return User::query()
            ->with(['role:id,name,slug', 'branch:id,name'])
            ->orderBy('id')
            ->get()
            ->map(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'roleId' => $user->role_id,
                'role' => $user->role?->name ?? 'Kasir',
                'roleSlug' => $user->role?->slug ?? 'kasir',
                'branchId' => $user->branch_id,
                'branch' => $user->branch?->name ?? 'Semua Cabang',
                'isActive' => (bool) $user->is_active,
                'status' => $user->is_active ? 'Aktif' : 'Nonaktif',
            ]);
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function listRolesWithPermissions(): Collection
    {
        return Role::query()
            ->with('permissions:id,slug')
            ->orderBy('id')
            ->get()
            ->map(fn (Role $role) => [
                'id' => $role->id,
                'name' => $role->name,
                'slug' => $role->slug,
                'description' => $role->description ?? '',
                'permissionSlugs' => $role->permissions->pluck('slug')->values()->all(),
            ]);
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function listPermissions(): Collection
    {
        return Permission::query()
            ->orderBy('id')
            ->get()
            ->map(fn (Permission $p) => [
                'id' => $p->id,
                'name' => $p->name,
                'slug' => $p->slug,
                'group' => $p->group,
            ]);
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function listBranches(): Collection
    {
        return Branch::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get(['id', 'code', 'name'])
            ->map(fn (Branch $b) => [
                'id' => $b->id,
                'code' => $b->code,
                'name' => $b->name,
            ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createUser(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role_id' => $data['roleId'],
            'branch_id' => $data['branchId'] ?: null,
            'is_active' => (bool) $data['isActive'],
            'email_verified_at' => now(),
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateUser(User $user, array $data): User
    {
        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'role_id' => $data['roleId'],
            'branch_id' => $data['branchId'] ?: null,
            'is_active' => (bool) $data['isActive'],
        ];

        if (! empty($data['password'])) {
            $payload['password'] = $data['password'];
        }

        $user->update($payload);

        return $user;
    }

    /**
     * @param  array<int, string>  $permissionSlugs
     */
    public function syncRolePermissions(Role $role, array $permissionSlugs): void
    {
        if ($role->slug === 'owner') {
            return;
        }

        $permissionIds = Permission::query()
            ->whereIn('slug', $permissionSlugs)
            ->pluck('id')
            ->all();

        $role->permissions()->sync($permissionIds);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createRole(array $data): Role
    {
        $slug = Str::slug($data['name']);
        if (Role::where('slug', $slug)->exists()) {
            throw ValidationException::withMessages([
                'name' => 'Role dengan nama tersebut sudah ada.',
            ]);
        }

        $role = Role::create([
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?: null,
        ]);

        if (! empty($data['permissions'])) {
            $this->syncRolePermissions($role, $data['permissions']);
        }

        return $role;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateRole(Role $role, array $data): Role
    {
        if ($role->slug === 'owner') {
            throw ValidationException::withMessages([
                'name' => 'Role Owner tidak dapat diubah.',
            ]);
        }

        $role->update([
            'name' => $data['name'],
            'description' => $data['description'] ?: null,
        ]);

        return $role;
    }

    public function deleteRole(Role $role): void
    {
        if (in_array($role->slug, ['owner', 'admin', 'kasir'], true)) {
            throw ValidationException::withMessages([
                'role' => 'Role bawaan sistem tidak dapat dihapus.',
            ]);
        }

        if ($role->users()->exists()) {
            throw ValidationException::withMessages([
                'role' => 'Role masih digunakan oleh pengguna aktif.',
            ]);
        }

        $role->delete();
    }
}
