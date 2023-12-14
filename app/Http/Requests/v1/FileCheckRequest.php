<?php

namespace App\Http\Requests\v1;

use App\Enums\FileStatusEnum;
use App\Rules\FileStatusRule;
use App\Rules\RelatedRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class FileCheckRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        // Assign the authenticated user's ID to the 'user_id' field
        $this->merge(['user_id' => Auth::id()]);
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
            'file_ids' => 'required|array',
            'file_ids.*' => [
                'integer',
                new FileStatusRule(FileStatusEnum::FREE()), new RelatedRule($this->group, 'files'),
            ],
            'user_id' => [
                'required',
                new RelatedRule($this->group, 'members'), // Use the RelatedRule for the user
            ],
        ];
    }
}
