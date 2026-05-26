<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AktivitasLog extends Model
{
    protected $table = 'aktivitas_log';

    protected $fillable = ['user_id', 'aktivitas', 'ip_address'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
