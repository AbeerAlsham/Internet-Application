<?php

namespace App\Models;

use App\Traits\AuditAttribute;
use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use WendellAdriel\Lift\Attributes\Cast;
use WendellAdriel\Lift\Attributes\CreateRules;
use WendellAdriel\Lift\Attributes\Fillable;
use WendellAdriel\Lift\Attributes\Immutable;
use WendellAdriel\Lift\Attributes\PrimaryKey;
use WendellAdriel\Lift\Attributes\Relations\BelongsTo;
use WendellAdriel\Lift\Attributes\Relations\BelongsToMany;
use WendellAdriel\Lift\Attributes\Relations\HasMany;
use WendellAdriel\Lift\Attributes\Rules;
use WendellAdriel\Lift\Attributes\UpdateRules;
use WendellAdriel\Lift\Lift;

#[HasMany(File::class, 'files')]
#[BelongsToMany(User::class, 'members')]
#[BelongsTo(User::class, 'creator')]
class Group extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    use HasFactory, Cacheable, AuditAttribute, Lift;

    #[PrimaryKey]
    public int $id;

    #[Fillable]
    #[Rules(['string', 'max:255', 'min:3'])]
    #[CreateRules(['required'])]
    #[UpdateRules(['sometimes', 'unique:groups,title'])]
    public string $title;

    #[Fillable]
    #[UpdateRules(['sometimes', 'string'])]
    public string $description;

    #[Fillable]
    #[Immutable]
    #[Cast('int')]
    public int $user_id;

    protected $auditInclude = ['title', 'description'];

    // Retrieve only the groups where the authenticated user is a member
    public function scopeOfUser($query, $userId)
    {

        return $query->whereHas('members', function ($query) use ($userId) {
            $query->where('users.id', $userId);
        });
    }

    // number of changes applied on each file in the group
    public function getFileChangeReport()
    {
        return $this->files()
            ->withCount('audits')
            ->get()
            ->pluck('audits_count', 'id');
    }

    // how many changes applied by each user in the group on each file
    public function getUserChangeReport()
    {
        return $this->files()
            ->with('audits')
            ->get()
            ->flatMap(function ($file) {
                return $file->audits;
            })
            ->groupBy('user_id')
            ->map(function ($audits, $userId) {
                return count($audits);
            });
    }
}
