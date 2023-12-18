<?php

namespace App\Models;

use App\Enums\FileStatusEnum;
use App\Traits\Auditable;
use App\Traits\Cacheable;
use App\Traits\GetRelationships;
// use App\Traits\RelationshipsTrait;
use Illuminate\Database\Eloquent\Model;
use WendellAdriel\Lift\Attributes\Cast;
use WendellAdriel\Lift\Attributes\CreateRules;
use WendellAdriel\Lift\Attributes\Fillable;
use WendellAdriel\Lift\Attributes\Hidden;
use WendellAdriel\Lift\Attributes\Immutable;
use WendellAdriel\Lift\Attributes\PrimaryKey;
use WendellAdriel\Lift\Attributes\Relations\BelongsTo;
use WendellAdriel\Lift\Lift;
use App\Models\Group;

#[BelongsTo(User::class, 'creator')]
#[BelongsTo(Group::class, 'group')]
class File extends Model
{
    use Cacheable, Lift, Auditable;

    #[PrimaryKey]
    public int $id;

    #[Fillable]
    #[CreateRules(['required'])]
    #[Immutable]
    #[Cast('int')]
    public int $user_id;

    #[Hidden]
    #[CreateRules(['required', 'string'])]
    #[Fillable]
    public string $path;

    #[Fillable]
    // #[Cast(FileStatusEnum::class)]
    public string $status;

    #[Fillable]
    #[Immutable]
    #[Cast('int')]
    public int $group_id;

    // // The attributes that should be audited.
    // protected array $auditableAttributes = [
    //     'status',
    // ];

    // // The events that should trigger an audit.
    // protected array $auditableEvents = [
    //     'updated',
    // ];

    // Get the audits for the file and count changes by each user
    public function getFileUserChangeReport()
    {
        return $this->audits()
            ->get()
            ->groupBy('user_id')
            ->mapWithKeys(function ($audits, $userId) {
                return [$userId => count($audits)];
            });
    }
    
    public function group(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Group::class);
    }
    
}
