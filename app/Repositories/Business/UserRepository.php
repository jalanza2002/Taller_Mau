<?php

namespace App\Repositories\Business;

use App\Models\User;
use App\Repositories\Repository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * @method Builder<User> query()
 * @method Collection<int, User> getAll(array|string $columns = ['*'])
 * @method User findById(mixed $id, array|string $relations = [], array|string $columns = ['*'])
 * @method User create(array $data)
 * @method bool update(User $model, array $data = [])
 * @method bool delete(User $model, bool $forceDelete = false)
 */
class UserRepository extends Repository
{
    public function __construct()
    {
        parent::__construct(new User());
    }
}
