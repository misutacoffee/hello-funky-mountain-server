<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'title',
        'body',
        'sent_date',
        'read_date',
        'archived_date',
        'deleted_date',
        'marked_as_read',
        'sent_by_uuid',
        'sent_to_uuid',
        'user_uuid',
        'uuid',
    ];

    public function sentBy()
    {
        return $this->hasOne(ContractUser::class, 'uuid', 'sent_by_uuid');
    }
    
    public function sentTo()
    {
        return $this->hasOne(User::class, 'uuid', 'sent_to_uuid');
    }
    
}
