<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * This is an abstract base repository class that provides common CRUD operations.
 */
abstract class Repository
{
    /**
     * Constructor for the repository.
     */
    public function __construct(protected Model $model) {}

    /**
     * Get all records from the associated model.
     *
     * @param array|string $columns
     * @return Collection<int, Model>
     */
    public function getAll(array|string $columns = ['*']): Collection
    {
        return $this->model->all($columns);
    }

    /**
     * Find a record by its ID.
     *
     * @throws ModelNotFoundException
     */
    public function findById(
        mixed $id,
        array|string $relations = [],
        array|string $columns = ['*']
    ): Model {
        return $this->model->query()
            ->with($relations)
            ->findOrFail($id, $columns);
    }

    /**
     * Create a new record.
     */
    public function create(array $data): Model
    {
        return $this->model->create($data);
    }

    /**
     * Update a record by its primary key.
     */
    public function updateById(mixed $id, array $data = []): bool
    {
        $model = $this->findById($id);

        return $this->update($model, $data);
    }

    /**
     * Update an existing model.
     */
    public function update(Model $model, array $data = []): bool
    {
        $model->fill($data);

        return $model->save();
    }

    /**
     * Delete a record by its primary key.
     */
    public function deleteById(mixed $id, bool $forceDelete = false): bool
    {
        $model = $this->findById($id);

        return $this->delete($model, $forceDelete);
    }

    /**
     * Delete an existing model.
     */
    public function delete(Model $model, bool $forceDelete = false): bool
    {
        if ($forceDelete) {
            return (bool) $model->forceDelete();
        }

        return (bool) $model->delete();
    }

    /**
     * Begin querying the model.
     *
     * @return Builder<Model>
     */
    public function query(): Builder
    {
        return $this->model->query();
    }
}
