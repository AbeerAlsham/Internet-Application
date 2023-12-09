<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use WendellAdriel\Lift\Attributes\Immutable;
use WendellAdriel\Lift\Attributes\Cast;
use WendellAdriel\Lift\Attributes\CreateRules;
use WendellAdriel\Lift\Attributes\Fillable;
use WendellAdriel\Lift\Attributes\Hidden;
use WendellAdriel\Lift\Attributes\PrimaryKey;
use WendellAdriel\Lift\Attributes\Relations\BelongsToMany;
use WendellAdriel\Lift\Attributes\Relations\HasMany;
use WendellAdriel\Lift\Lift;

#[HasMany(File::class)]
#[BelongsToMany(Group::class)]
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, Lift;

    #[PrimaryKey]
    public int $id;

    #[Fillable]
    #[CreateRules(['required', 'min:6', 'max:255', 'string'])]
    public string $name;

    #[Fillable, Immutable, Hidden]
    #[CreateRules(['required', 'min:4', 'max:255', 'string', 'unique:users,username'])]
    public string $username;

    #[Fillable, Hidden]
    #[CreateRules(['required', 'min:6', 'max:255'])]
    public string $password;

    #[Fillable, Cast('date')]
    #[CreateRules(['sometimes', 'date'])]
    public string $birthdate;

    #[Hidden]
    public string $remember_token;

    public function scopeWithSharedGroups($query, $otherUserId)
    {
        return $query->whereHas('groups.users', function ($query) use ($otherUserId) {
            $query->where('users.id', $otherUserId);
        });
    }
}
