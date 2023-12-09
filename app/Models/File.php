<?php

namespace App\Models;

use App\Enums\FileStatusEnum;
use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;
use WendellAdriel\Lift\Attributes\Cast;
use WendellAdriel\Lift\Attributes\CreateRules;
use WendellAdriel\Lift\Attributes\Fillable;
use WendellAdriel\Lift\Attributes\Hidden;
use WendellAdriel\Lift\Attributes\Immutable;
use WendellAdriel\Lift\Attributes\PrimaryKey;
use WendellAdriel\Lift\Attributes\Relations\BelongsTo;
use WendellAdriel\Lift\Lift;

#[BelongsTo(User::class, 'creator')]
#[BelongsTo(Group::class, 'group')]
class File extends Model
{
    use Cacheable, Auditable, Lift;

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
    #[Cast(FileStatusEnum::class)]
    public FileStatusEnum $status;

    #[Fillable]
    #[Immutable]
    #[Cast('int')]
    public int $group_id;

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
}
