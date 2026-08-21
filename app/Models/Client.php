<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToTenant;

class Client extends Model
{
    use BelongsToTenant;
    protected $fillable = [
        'user_id',
        'name',
        'company',
        'client_type',
        'email',
        'phone',
        'tax_id',
        'notes',
        'status',
    ];

    // Relationships
    public function magicLinks()
    {
        return $this->hasMany(MagicLink::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function files()
    {
        return $this->hasMany(File::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function projectUpdates()
    {
        return $this->hasMany(ProjectUpdate::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'recipient_id')
                    ->where('recipient_type', 'client');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }    
}
