<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Models\File;

class FileStatusRule implements Rule
{
    /**
     * The expected status value.
     *
     * @var string
     */
    protected $status;

    /**
     * Create a new rule instance.
     *
     * @param  string  $status
     * @return void
     */
    public function __construct($status)
    {
        $this->status = $status;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $file = File::find($value);

        return $file && $file->status == $this->status;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'The file status is not :status.';
    }
}
