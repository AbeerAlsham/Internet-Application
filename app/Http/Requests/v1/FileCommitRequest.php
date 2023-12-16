<?php

namespace App\Http\Requests\v1;

use App\Enums\FileStatusEnum;
use App\Models\File;
use App\Rules\FileStatusRule;
use App\Rules\IsSameValueRule;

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
        $file = File::find($this->File_id)->first();
        return [
            'file' => ['required', 'file', 'mimes:doc,docx,txt', 'max:10240'],
            'File_id' => [new FileStatusRule(FileStatusEnum::LOCKED())],
        //   'user_id' => new IsSameValueRule($file->audits()->latest()->first()->user_id),
        ];
    }
}
