<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Content extends Model
{
    protected $fillable = [
        'module_id',
        'type',
        'content',
        'file_path',
        'file_original_name',
        'order'
    ];

    public function module()
    {
        return $this->belongsTo(Module::class);
    }
}
