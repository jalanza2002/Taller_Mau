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

    public function getAll(): Collection
    {
        return $this->userRepository->getAll();
    }

    public function findById(string $id): User
    {
        return $this->userRepository->findById($id);
    }

    public function create(array $data): User
    {
        return $this->userRepository->create($data);
    }

    public function update(string $id, array $data): bool
    {
        $user = $this->userRepository->findById($id);

        return $this->userRepository->update($user, $data);
    }

    public function delete(string $id): bool
    {
        $user = $this->userRepository->findById($id);

        return $this->userRepository->delete($user);
    }

    public function getAllPermissions(): Collection
    {
        return Permission::orderBy('name')->get();
    }

    public function getUserPermissions(string $userId): Collection
    {
        $user = $this->userRepository->findById($userId);

        return $user->permissions;
    }

    public function syncUserPermissions(string $userId, array $permissionIds): void
    {
        $user = $this->userRepository->findById($userId);

        $user->permissions()->sync($permissionIds);
    }
}
