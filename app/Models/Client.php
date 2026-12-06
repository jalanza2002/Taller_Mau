<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Client extends Model
{
    use HasUuids;

    protected $table = 'client';
    protected $primaryKey = 'client_id';

    protected $fillable = [
        'name',
        'ID_number',
        'email',
        'phone'
    ];

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class, 'client_id', 'client_id');
    }
    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'client_id', 'client_id');
    }
}
