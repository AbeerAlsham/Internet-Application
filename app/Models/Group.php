<?php

namespace App\Models;

use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;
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
#[BelongsToMany(User::class, 'users')]
#[BelongsTo(User::class, 'creator')]
class Group extends Model
{
    use HasFactory, Cacheable, Auditable, Lift;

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
}
