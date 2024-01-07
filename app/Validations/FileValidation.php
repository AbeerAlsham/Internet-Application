<?php

namespace App\Validations;

use App\Enums\FileStatusEnum;
use Spatie\Enum\Laravel\Rules\EnumRule;

class FileValidation extends ModelValidation
{
    public function rules()
    {
        return [
            'status' => new EnumRule(FileStatusEnum::class),
            'path' => ['string', 'min:3'],
            'file_name' => ['string', 'min:1'],
        ];
    }

    public function createRules()
    {
        return [
            'user_id' => ['required', 'integer'],
            'path' => 'required',
            'file_name' => 'required',
            'group_id' => 'required'
        ];
    }

    public function updateRules()
    {
        return [
            // Add your validation rules for the updating event here
        ];
    }

    public function deleteRules()
    {
        return [
            // Add your validation rules for the deleting event here
        ];
    }
}
