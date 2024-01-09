<?php

namespace App\Models;

use App\Traits\Auditable;
use App\Traits\Cacheable;
use App\Traits\ValidatesModel;
use App\Validations\FileValidation;
use Illuminate\Database\Eloquent\Model;
use WendellAdriel\Lift\Attributes\Cast;
use WendellAdriel\Lift\Attributes\CreateRules;
use WendellAdriel\Lift\Attributes\Fillable;
use WendellAdriel\Lift\Attributes\Hidden;
use WendellAdriel\Lift\Attributes\Immutable;
use WendellAdriel\Lift\Attributes\PrimaryKey;
use WendellAdriel\Lift\Attributes\Relations\BelongsTo;
use WendellAdriel\Lift\Lift;

#[BelongsTo(User::class, 'creator')]
#[BelongsTo(Group::class, 'groups')]
class File extends Model
{
    use Cacheable, Lift, Auditable, ValidatesModel;

    #[PrimaryKey]
    public int $id;

    #[Fillable]
    #[Immutable]
    #[Cast('int')]
    public int $user_id;

    #[Hidden]
    #[Fillable]
    public string $path;

    #[Fillable]
    public string $file_name;

    #[Fillable]
    public string $status;

    #[Fillable]
    #[Immutable]
    #[Cast('int')]
    public int $group_id;


    // The attributes that should be audited.
    protected array $auditableAttributes = [
        'status',
    ];

    // Get the audits for the file and count changes by each user
    public function getFileUserChangeReport()
    {
        return $this->audits()
            ->with('user')
            ->cursor()
            ->groupBy('user_id')
            ->map(function ($audits, $userId) {
                return [
                    'username' => $audits->first()->user->username,
                    'count' => count($audits),
                ];
            });
    }


    public function rules()
    {
        return FileValidation::class;
    }
}
