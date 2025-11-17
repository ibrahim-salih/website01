<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\SoftDeletes;

class Testimonial extends Model
{
    use HasFactory;
    use SoftDeletes; // Add this line to enable soft deletes
    use HasTranslations;

    protected $table = 'testimonials';

    public $translatable = ['fullname','job','country','description'];

    protected $fillable = ['fullname','image','job','country','description','link','faceLink','twLink','linLink','mobile','status','deleted_at','created_at','updated_at'];
}
