<?php

namespace App\Rules;

use App\Models\User;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Request;

class ValidCredentials implements Rule
{
    
    public function __construct()
    {
        //
    }

    public function passes($attribute, $value)
    {
        // Assuming $attribute is 'password' and $value is the password input
        $username = request('username');
        $user = User::where('username', $username)->first();

        if ($user && Hash::check($value, $user->password)) {
           
            return true;
        }

        return false;
    }

    /**
     * Get the validation error message.
     *
     * @return string 
     */
    public function message()
    {
        return 'Invalid credentials';
    }
}
 