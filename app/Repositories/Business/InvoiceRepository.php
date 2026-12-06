<?php

namespace App\Repositories\Business;

use App\Models\Invoice;
use App\Repositories\Repository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * @method Builder<Invoice> query()
 * @method Collection<int, Invoice> getAll(array|string $columns = ['*'])
 * @method Invoice findById(mixed $id, array|string $relations = [], array|string $columns = ['*'])
 * @method Invoice create(array $data)
 * @method bool update(Invoice $model, array $data = [])
 * @method bool delete(Invoice $model, bool $forceDelete = false)
 */
class InvoiceRepository extends Repository
{
    public function __construct()
    {
        parent::__construct(new Invoice());
    }
}
