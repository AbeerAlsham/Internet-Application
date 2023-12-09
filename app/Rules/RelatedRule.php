<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Database\Eloquent\Model;

class RelatedRule implements Rule
{
    protected $relation;
    protected $model;
    public function __construct(Model $model, $relation)
    {
        $this->model = $model;
        $this->relation = $relation;
    }

    public function passes($attribute, $value)
    {
        // Check if the file with the given ID is related to the group
        return $this->model->{$this->relation}()->where('id', $value)->exists();
    }

    public function message()
    {
        return 'The :attribute is not related to the correct model.';
    }
}
