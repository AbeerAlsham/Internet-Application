<?php

namespace App\Http\Requests\v1;

use Illuminate\Foundation\Http\FormRequest;

class FileStoreRequest extends FormRequest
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
        // Check if the file is required, has a valid mime type, and does not exceed a certain size
        return [
            'file' => ['required', 'file', 'mimes:doc,docx,txt', 'max:10240'], // 10 MB limit
        ];
    }
}
