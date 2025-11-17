<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Setting extends Model
{
    use HasFactory;
    use HasTranslations;

    protected $table = 'settings';

    public $translatable = ['siteName','address','meta_description','meta_keywords'];

    protected $fillable = ['siteName', 'logo', 'favicon', 'address','meta_description','meta_keywords', 'status','soondate','created_at', 'updated_at'];
}
