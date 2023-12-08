<?php

namespace App\Http\Requests\v1;

use App\Enums\FileStatusEnum;
use App\Rules\FileStatusRule;
use Illuminate\Foundation\Http\FormRequest;

class FileFreeRequest extends FormRequest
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
            'file_ids' => 'required|array',
            'file_ids.*' => [
                'integer',
                new FileStatusRule(FileStatusEnum::LOCKED())
            ],
        ];
    }
}
