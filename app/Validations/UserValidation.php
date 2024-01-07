<?php

namespace App\Validations;

class UserValidation extends ModelValidation
{
    public function rules()
    {
        return [
            'name' => ['min:6', 'max:255', 'string'],
            'username' => ['min:4', 'max:255', 'string'],
            'password' => ['min:6', 'max:255'],
            'birthdate' => ['date', 'nullable']
        ];
    }

    public function createRules()
    {
        return [
            'name' => 'required',
            'username' => ['required', 'unique:users,username'],
            'password' => 'required',
            'birthdate' => 'sometimes',
        ];
    }

    public function updateRules()
    {
        return [
            'username' => ['unique:users,username,' . $this->model->id]
        ];
    }

    public function deleteRules()
    {
        return [
            // Add your validation rules for the deleting event here
        ];
    }
}
