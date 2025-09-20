<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MailLog extends Model
{
    protected $fillable = ['mail_id', 'user_id', 'action', 'notes'];

    public function mail()
    {
        return $this->belongsTo(Mail::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
