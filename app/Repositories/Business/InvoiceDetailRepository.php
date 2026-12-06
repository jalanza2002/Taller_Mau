<?php

namespace App\Repositories\Business;

use App\Models\InvoiceDetail;
use App\Repositories\Repository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * @method Builder<InvoiceDetail> query()
 * @method Collection<int, InvoiceDetail> getAll(array|string $columns = ['*'])
 * @method InvoiceDetail findById(mixed $id, array|string $relations = [], array|string $columns = ['*'])
 * @method InvoiceDetail create(array $data)
 * @method bool update(InvoiceDetail $model, array $data = [])
 * @method bool delete(InvoiceDetail $model, bool $forceDelete = false)
 */
class InvoiceDetailRepository extends Repository
{
    public function __construct()
    {
        parent::__construct(new InvoiceDetail());
    }
}
