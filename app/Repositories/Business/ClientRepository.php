<?php

namespace App\Repositories\Business;

use App\Models\Client;
use App\Repositories\Repository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * @method Builder<Client> query()
 * @method Collection<int, Client> getAll(array|string $columns = ['*'])
 * @method Client findById(mixed $id, array|string $relations = [], array|string $columns = ['*'])
 * @method Client create(array $data)
 * @method bool update(Client $model, array $data = [])
 * @method bool delete(Client $model, bool $forceDelete = false)
 */
class ClientRepository extends Repository
{
    public function __construct()
    {
        parent::__construct(new Client());
    }

    /**
     * Search clients by name or identification number.
     */
    public function search(string $term): Collection
    {
        return $this->model->newQuery()
            ->where(function (Builder $query) use ($term) {
                $query->where('name', 'LIKE', "%{$term}%")
                    ->orWhere('ID_number', 'LIKE', "%{$term}%");
            })
            ->orderBy('name')
            ->get();
    }
}
