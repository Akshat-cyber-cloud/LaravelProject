<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class FriendRequest extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'friend_requests';

    protected $fillable = [
        'sender_id',
        'receiver_id',
        'status', // 'pending', 'accepted', 'rejected'
    ];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
}
