<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    //Call migration
    protected $table = 'events';
    protected $fillable = ['organizer_id','title','desc','start_date','end_date','status'];

    //Function for get events session
    public function sessions_detail() {
        return $this->hasMany(EventSession::class);
    }
    
}
