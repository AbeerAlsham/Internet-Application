<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Models\File;
use Illuminate\Support\Facades\Auth;

class FileRestrictedCheckRule implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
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

        // Get the file model by id
        $file = File::find($value);


        // Check if the file exists and is auditable
        if ($file && $file->auditable()) {

            // Get the last audit event for the file
            $lastAudit = $file->audits()->latest()->first();

            // Check if the last audit user is the same as the current user
            if ($lastAudit && $lastAudit->user_id != Auth::id()) {

                // Return false to indicate validation failure
                return false;
            }
        }
        // Return true to indicate validation success
        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return "The file with id :value was last modified by another user.";
    }
}
