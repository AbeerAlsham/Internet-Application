<?php

namespace App\Http\Requests\v1;

use App\Enums\FileStatusEnum;
use App\Rules\FileStatusRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class FileCommitRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        // Assign the authenticated user's ID to the 'user_id' field
        $this->merge(['user_id' => auth('sanctum')->user()->id]);

        $this->merge(['File_id' => $this->route('file')->id]);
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
            'file' => ['required', 'file', 'mimes:doc,docx,txt', 'max:10240'],
            'File_id' => new FileStatusRule(FileStatusEnum::LOCKED()),

            //  $this->file->latestAudit()->user_id==$user_id,

        ];
    }
}
