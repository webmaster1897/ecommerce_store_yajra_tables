<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usern extends Model
{
     protected $table = 'user_names';
 
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'password',
        'hobbies',
       'image',
    ];
   

}

