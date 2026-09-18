<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionRequest extends Model
{
    protected $fillable = ['user_id', 'requested_plan', 'billing_cycle', 'payment_reference', 'status', 'support_ticket_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function supportTicket()
    {
        return $this->belongsTo(SupportTicket::class);
    }
}
