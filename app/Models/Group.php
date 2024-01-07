<?php

namespace App\Models;

use App\Traits\Cacheable;
use App\Traits\ValidatesModel;
use App\Validations\GroupValidation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;
use WendellAdriel\Lift\Attributes\Cast;
use WendellAdriel\Lift\Attributes\Fillable;
use WendellAdriel\Lift\Attributes\Hidden;
use WendellAdriel\Lift\Attributes\Immutable;
use WendellAdriel\Lift\Attributes\PrimaryKey;
use WendellAdriel\Lift\Attributes\Relations\BelongsTo;
use WendellAdriel\Lift\Attributes\Relations\BelongsToMany;
use WendellAdriel\Lift\Attributes\Relations\HasMany;
use WendellAdriel\Lift\Lift;

#[HasMany(File::class, 'files')]
#[BelongsToMany(User::class, 'members')]
#[BelongsTo(User::class, 'creator')]
class Group extends Model
{
    use HasFactory, Cacheable, Auditable, Lift, ValidatesModel;

    #[PrimaryKey]
    public int $id;

    #[Fillable]
    public string $title;

    #[Fillable]
    public ?string $description;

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
            ->map(function ($file) {
                return [
                    'file_id' => $file->id,
                    'file_name' => $file->file_name,
                    'audits_count' => $file->audits_count
                ];
            });
    }


    // how many changes applied by each user in the group on each file
    public function getUserChangeReport()
    {
        return $this->files()   
            ->with('audits')
            ->get()
            ->flatMap(function ($file) {
                return $file->audits->map(function ($audit) use ($file) {
                    return [
                        'user_id' => $audit->user_id,
                        'file_id' => $file->id,
                        'file_name' => $file->file_name,
                        'audits_count' => 1
                    ];
                });
            })
            ->groupBy(['user_id', 'file_id'])
            ->map(function ($audits, $keys) {
                return [
                    'user_id' => $keys[0],
                    'file_id' => $keys[1],
                    'file_name' => $audits->first()['file_name'],
                    'audits_count' => $audits->sum('audits_count')
                ];
            });
    }

    public function rules(): string
    {
        return GroupValidation::class;
    }
}
