<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Image extends Model
{
    use HasFactory;
    use HasTranslations;

    protected $table = 'images';

    // public $translatable = ['title'];

    protected $fillable = ['user_id','post_id','image','created_at','updated_at'];
    
    public function client(){
        return $this->belongsTo('App\Models\User','user_id');
    }

    public function post(){
        return $this->belongsTo('App\Models\Post','post_id');
    }
}
