<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contact extends Model
{
    use HasFactory;
    // use SoftDeletes; // Add this line to enable soft deletes
    use HasTranslations;

    protected $table = 'contacts';

    public $translatable = ['address'];

    protected $fillable = ['mobile','address','location', 'watsapp', 'email', 'facebook', 'twitter','linkdn','google','youtube','instagram', 'created_at', 'updated_at'];
}
