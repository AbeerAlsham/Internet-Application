<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Models\File;

class IsSameValueRule implements Rule
{
    /**
     * The expected status value.
     *
     * @var string
     */
    protected $content;

    /**
     * Create a new rule instance.
     *
     * @param  string  $status
     * @return void
     */
    public function __construct($content)
    {
        $this->content= $content;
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
        // $file = File::find($value);

        return $value == $this->content;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'The content do not equal the value ';
    }
}
