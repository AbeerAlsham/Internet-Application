<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class File extends Model
{

    protected $hidden = ['path'];
    protected $appends = ['url'];

    public function getUrlAttribute(): string
    {
        // return the URL of the file in the local disk
        return Storage::disk('local')->url($this->path);
    }

}
