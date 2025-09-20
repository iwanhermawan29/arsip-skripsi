<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mail extends Model
{
    protected $fillable = [
        'type',
        'no_surat',
        'tgl_surat',
        'pengirim',
        'penerima',
        'perihal',
        'keterangan',
        'file_path',
        'status',
        'archived_at',
        'created_by'
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function logs()
    {
        return $this->hasMany(MailLog::class);
    }

    public function scopeIncoming($q)
    {
        return $q->where('type', 'in');
    }
    public function scopeOutgoing($q)
    {
        return $q->where('type', 'out');
    }
}
