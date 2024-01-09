<?php

namespace App\Traits;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Validator;

trait ValidatesModel
{
    // Define a boot method to register the model events
    public static function bootValidatesModel()
    {
        static::creating(function ($model) {
            self::executeValidation($model, 'create');
        });

        static::updating(function ($model) {
            self::executeValidation($model, 'update');
        });

        static::deleting(function ($model) {
            self::executeValidation($model, 'delete');
        });
    }

    public static function executeValidation($model, $rule)
    {
        // Get the validation class from model class
        $validation = $model->rules();

        // Resolve an instance and Use App::makeWith and pass the model as a parameter
        $validation = App::makeWith($validation, ['model' => $model]);

        // Use the getRule method to get the validation rules for the event
        $rules = $validation->getRule($rule);

        // Validate the model attributes
        Validator::make($model->attributes, (array)$rules)->validate();
    }
}
