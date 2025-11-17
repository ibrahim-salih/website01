<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactUser extends Model
{
    //
    protected $table = "contctusers";
    public $fillable = ['id','email','name','phone','subject','message','created_at','updated_at'];
}
