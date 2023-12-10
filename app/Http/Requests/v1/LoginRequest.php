<?php

namespace App\Http\Requests\v1;

use App\Models\User;
use App\Rules\ValidCredentials;
use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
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
            'username' => ['required', 'min:4', 'max:255', 'string', 'exists:users,username'],
            'password' => ['required', 'min:4', 'max:255', new ValidCredentials],
        ];
    }

    public function passedValidation()
    {
        $user = User::where('username', $this->username)->first();
        $this->merge([
            'user' => $user]);}
}
