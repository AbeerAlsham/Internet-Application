<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Enums\FileStatusEnum;
use App\Traits\ValidatesModel;
use App\Validations\UserValidation;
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
    use HasApiTokens, HasFactory, Notifiable, Lift, ValidatesModel;

    #[PrimaryKey]
    public int $id;

    #[Fillable]
    public string $name;

    #[Fillable, Immutable, Hidden]
    public string $username;

    #[Fillable, Hidden]
    public string $password;

    #[Fillable, Cast('date:Y-m-d')]
    public $birthdate;

    #[Hidden]
    public  $remember_token;

    public function scopeWithSharedGroups($query, $otherUserId)
    {
        return $query->whereHas('groups.members', function ($query) use ($otherUserId) {
            $query->where('users.id', $otherUserId);
        });
    }
    public static function boot()
    {
        parent::boot();
        static::deleting(function ($user) {

            if ($user->files()->where('status', '!=', FileStatusEnum::FREE()->value)->exists()) {
                return false;
            }

            foreach ($user->files as $file) {
                unlink(storage_path('app/' . $file->path));
            }
        });
    }

    public function rules()
    {
        return UserValidation::class;
    }
}
