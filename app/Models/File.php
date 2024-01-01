<?php

namespace App\Models;

use App\Traits\Auditable;
use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use WendellAdriel\Lift\Attributes\Cast;
use WendellAdriel\Lift\Attributes\CreateRules;
use WendellAdriel\Lift\Attributes\Fillable;
use WendellAdriel\Lift\Attributes\Hidden;
use WendellAdriel\Lift\Attributes\Immutable;
use WendellAdriel\Lift\Attributes\PrimaryKey;
use WendellAdriel\Lift\Lift;

//#[BelongsTo(User::class, 'creator')]
//#[BelongsTo(Group::class, 'group')]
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


    // The attributes that should be audited.
    protected array $auditableAttributes = [
        'status',
    ];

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
    public static function storeFiles(Group $group)
    {
        $file = request('file');
        $name = $file->getClientOriginalName();
        $filePath = 'files/' . $group->title;

        if ($group->files()->where('path', $filePath . '/' . $name)->exists()) {
            $uniqueFileName = md5(time()) . '_' . $name;
        } else {
            $uniqueFileName = $name;
        }

        return $atttributes['path'] = $file->storeAs($filePath, $uniqueFileName, 'local');

    }
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }
}
