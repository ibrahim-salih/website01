<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\SoftDeletes;

class About extends Model
{
    use HasFactory;
    // use SoftDeletes; // Add this line to enable soft deletes
    use HasTranslations;
    public $translatable = ['about_title','about_title2','about_slug', 'about_description', 'why_title','why_description','goals_title','goals_description','meta_description','meta_keywords'];
    protected $table = 'abouts';
    

    protected $fillable = ['about_title','about_title2', 'about_slug', 'about_description', 'image', 'image2', 'image3','vurl', 'why_title','why_description','goals_title','goals_description','workfrom','endprojects','newprojects','staf','meta_description','meta_keywords', 'created_at', 'updated_at'];
}
