<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasFactory;
    use SoftDeletes; // Add this line to enable soft deletes
    use HasTranslations;

    protected $table = 'services';

    public $translatable = ['title','slug','description','meta_description','meta_keywords'];

    protected $fillable = ['section_id','admin_id','title','slug','image','files','description','status','view','meta_description','meta_keywords','deleted_at','created_at','updated_at'];
    
    

    public function admin(){
        return $this->belongsTo('App\Models\Admin','admin_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
