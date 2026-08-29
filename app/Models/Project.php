<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToTenant;

class Project extends Model
{
    use BelongsToTenant;
    
    protected $fillable = [
        'client_id',
        'title',
        'description',
        'start_date',
        'expected_end_date',
        'status',
    ];

    protected $casts = [
    'start_date' => 'date',
    'expected_end_date' => 'date',
    ];

    // Relationships
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function files()
    {
        return $this->hasMany(File::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function projectUpdates()
    {
        return $this->hasMany(ProjectUpdate::class);
    }
}
