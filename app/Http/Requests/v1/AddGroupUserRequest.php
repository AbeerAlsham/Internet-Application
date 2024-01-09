<?php

namespace App\Http\Requests\v1;

use App\Rules\UserNotMember;
use Illuminate\Foundation\Http\FormRequest;

class AddGroupUserRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge([
            'group' => $this->route('group'),
            'user' => $this->route('user'),
        ]);
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'user' => [
                new UserNotMember($this->group)
            ]
        ];
    }
}
