<?php

namespace App\Models;

use App\Enums\FileStatusEnum;
use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use OwenIt\Auditing\Auditable;
use WendellAdriel\Lift\Attributes\Cast;
use WendellAdriel\Lift\Attributes\CreateRules;
use WendellAdriel\Lift\Attributes\Fillable;
use WendellAdriel\Lift\Attributes\Hidden;
use WendellAdriel\Lift\Attributes\Relations\BelongsTo;
use WendellAdriel\Lift\Lift;

#[BelongsTo(User::class, 'creator')]
#[BelongsTo(Group::class, 'group')]
class File extends Model
{
    use Cacheable, Auditable, Lift;

//    #[CreateRules(['required', 'string'])]
    #[Fillable]
    public string $file_name;

    #[Fillable]
    #[Cast('int')]
    public int $user_id;

    #[Hidden]
    #[Fillable]
    public string $path;

    #[Fillable]
    #[Cast(FileStatusEnum::class)]
    public FileStatusEnum $status;

    #[Fillable]
    #[Cast('int')]
    public int $group_id;

    public string $url;


    /**
     * Should the timestamps be audited?
     *
     * @var bool
     */
    protected bool $auditTimestamps = true;

    /**
     * Attributes to include in the Audit.
     *
     * @var array
     */
    protected array $auditInclude = ['status'];


    public function getUrlAttribute(): string
    {
        // return the URL of the file in the local disk
        return Storage::disk('local')->url($this->path);
    }
}
