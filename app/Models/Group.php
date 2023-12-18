<?php

namespace App\Models;

use App\Traits\Cacheable;
use App\Traits\ValidatesModel;
use App\Validations\GroupValidation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use WendellAdriel\Lift\Attributes\Cast;
use WendellAdriel\Lift\Attributes\Fillable;
use WendellAdriel\Lift\Attributes\Hidden;
use WendellAdriel\Lift\Attributes\Immutable;
use WendellAdriel\Lift\Attributes\PrimaryKey;
use WendellAdriel\Lift\Lift;

//#[HasMany(File::class, 'files')]
//#[BelongsToMany(User::class, 'members')]
//#[BelongsTo(User::class, 'creator')]
class Group extends Model
{
    use HasFactory, Cacheable, Auditable, Lift, ValidatesModel;

    #[PrimaryKey]
    public int $id;

    #[Fillable]
    public string $title;

    #[Fillable]
    public string $description;

    #[Fillable, Immutable, Hidden]
    #[Cast('int')]
    public int $user_id;

    // The attributes that should be audited.
    protected array $auditableAttributes = [
        'title', 'description',
    ];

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

    public function rules()
    {
        return GroupValidation::class;
    }

    public function files(): HasMany
    {
        return $this->hasMany(File::class);
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'members');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
