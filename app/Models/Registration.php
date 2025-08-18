<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    //Call migration
    protected $table = 'registrations';
    protected $fillable = ['user_id','event_id'];
}
