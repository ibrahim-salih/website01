<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\SoftDeletes;

class Team extends Model
{
    use HasFactory;
    use SoftDeletes; // Add this line to enable soft deletes
    use HasTranslations;

    protected $table = 'teams';

    public $translatable = ['fullname','job','country','description'];

    protected $fillable = ['fullname','image','job','country','description','faceLink','twLink','linLink','mobile','status','deleted_at','created_at','updated_at'];
}
