<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
     protected $fillable = [
        'title',
        'description',
        'category',
        'feature_video_path',
        'feature_video_original_name'
    ];

    public function modules()
    {
        return $this->hasMany(Module::class)->orderBy('order');
    }
}
