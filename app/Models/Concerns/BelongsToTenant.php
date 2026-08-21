<?php

namespace App\Models\Concerns;

trait BelongsToTenant
{
    public function scopeForUser($query, $user)
    {
        return $query->whereHas('client', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        });
    }

    public function belongsToUser($user)
    {
        return $this->client->user_id === $user->id;
    }
}
