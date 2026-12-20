<?php

namespace App\Services\Business;

use App\Repositories\Business\UserRepository;
use Illuminate\Database\Eloquent\Collection;
use App\Models\Permission;
use App\Models\User;

class UserService
{
    public function __construct(
        protected UserRepository $userRepository
    ) {}

    /**
     * Get all users.
     */
    public function getAll(): Collection
    {
        return $this->userRepository->getAll();
    }

    /**
     * Find a user by ID.
     */
    public function findById(string $id): User
    {
        return $this->userRepository->findById($id);
    }

    /**
     * Search users by name or email.
     */
    public function search(string $term): Collection
    {
        return $this->userRepository->search($term);
    }

    /**
     * Create a new user.
     */
    public function create(array $data): User
    {
        return $this->userRepository->create($data);
    }

    /**
     * Update an existing user.
     */
    public function update(string $id, array $data): bool
    {
        $user = $this->userRepository->findById($id);

        return $this->userRepository->update($user, $data);
    }

    /**
     * Delete a user by ID.
     */
    public function delete(string $id): bool
    {
        $user = $this->userRepository->findById($id);

        return $this->userRepository->delete($user);
    }

    /**
     * Get all available permissions.
     */
    public function getAllPermissions(): Collection
    {
        return Permission::orderBy('name')->get();
    }

    /**
     * Get permissions assigned to a user.
     */
    public function getUserPermissions(string $userId): Collection
    {
        $user = $this->userRepository->findById($userId);

        return $user->permissions;
    }

    /**
     * Sync permissions for a user.
     */
    public function syncUserPermissions(string $userId, array $permissionIds): void
    {
        $user = $this->userRepository->findById($userId);

        $user->permissions()->sync($permissionIds);
    }
}
