<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\SoftDeletes;

class Banner extends Model
{
    use HasFactory;
    use SoftDeletes; // Add this line to enable soft deletes
    use HasTranslations;

    protected $table = 'banners';

    public $translatable = ['title','slug','description'];

    protected $fillable = ['admin_id','title','slug','image','description','link','status','deleted_at','created_at','updated_at'];
    
    public function admin(){
        return $this->belongsTo('App\Models\Admin','admin_id');
    }
    
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
