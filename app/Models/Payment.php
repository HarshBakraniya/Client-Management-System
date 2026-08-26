<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToTenant;

class Payment extends Model
{
    use BelongsToTenant;
    protected $fillable = [
        'invoice_id',
        'client_id',
        'amount',
        'method',
        'reference_number',
        'payment_date',
        'proof_file',
        'status',
        'recorded_by',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'date',
    ];

    public $timestamps = ['created_at'];

    // Relationships
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}