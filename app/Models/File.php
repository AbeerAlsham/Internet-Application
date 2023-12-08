<?php

namespace App\Models;

use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use OwenIt\Auditing\Auditable;

class File extends Model
{
    use Cacheable, Auditable;

    protected $hidden = ['path'];
    protected $appends = ['url'];

    public function getUrlAttribute(): string
    {
        // return the URL of the file in the local disk
        return Storage::disk('local')->url($this->path);
    }

}
