<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'company_name',
        'email',
        'password',
        'role',
        'plan',
        'account_status',
    ];

    protected $hidden = [
        'password',
    ];

    // Relationships
    public function files()
    {
        return $this->hasMany(File::class, 'uploaded_by');
    }

    public function projectUpdates()
    {
        return $this->hasMany(ProjectUpdate::class, 'posted_by');
    }

    public function clients()
    {
        return $this->hasMany(Client::class);
    }

    public function supportTickets()
    {
        return $this->hasMany(SupportTicket::class);
    }

    public function subscriptionRequests()
    {
        return $this->hasMany(SubscriptionRequest::class);
    }

}
