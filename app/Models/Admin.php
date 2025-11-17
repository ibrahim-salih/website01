<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;

class Admin extends Authenticatable
{
     use HasFactory,HasRoles;

    protected $table="admins";
    protected $fillable=['name','email','mobile','image','status','last_seen','email_verified_at','password','remember_token','created_at','updated_at'];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $guard_name = 'admin';
    
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}
