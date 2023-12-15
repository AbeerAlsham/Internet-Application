<?php

namespace App\Validations;

class GroupValidation extends ModelValidation
{
    public function rules()
    {
        return [
            'title' => ['string', 'max:255', 'min:3'],
            'description' => ['sometimes', 'string']
        ];
    }

    public function createRules()
    {
        return [
            'title' => 'required'
        ];
    }

    public function updateRules()
    {
        return [
            'title' => ['unique:groups,title,' . $this->model->id]
        ];
    }

    public function deleteRules()
    {
        return [
            // Add your validation rules for the deleting event here
        ];
    }
}
