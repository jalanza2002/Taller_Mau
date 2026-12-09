<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\ENUMS\DocumentFormat;

class Invoice extends Model
{
    use HasUuids;

    protected $table = 'invoices';

    protected $primaryKey = 'invoice_id';

    protected $fillable = [
        'vehicle_id',
        'client_id',
        'user_id',
        'invoice_date',
        'description',
        'amount',
        'document_format',
        'file_path',
    ];

    protected function casts(): array
    {
        return [
            'invoice_date' => 'date',
            'amount' => 'decimal:2',
            'document_format' => DocumentFormat::class,
        ];
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id', 'vehicle_id');
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id', 'client_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function details()
    {
        return $this->hasMany(
            InvoiceDetail::class,
            'invoice_id',
            'invoice_id'
        );
    }
}
