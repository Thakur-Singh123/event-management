<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventSession extends Model
{
    //Call migration
    protected $table = 'event_sessions';
    protected $fillable = ['event_id','session_title','session_start','session_end'];
}
