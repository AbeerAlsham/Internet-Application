<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeValidation extends Command
{
    // Define the name and description of the command
    protected $signature = 'make:validation {model}';
    protected $description = 'Create a new validation file for a model';

    // Define the logic of the command
    public function handle()
    {
        // Get the validation folder path
        $folder = app_path('Validations');

        // Check if the folder does not exist
        if (!File::exists($folder)) {
            // Create the folder
            File::makeDirectory($folder);
        }

        // Get the model name from the argument
        $model = $this->argument('model');

        // Get the validation file path
        $path = app_path('Validations/' . $model . 'Validation.php');

        // Check if the file already exists
        if (File::exists($path)) {
            // Show an error message
            $this->error('The validation file already exists.');
            return;
        }

        // Create the validation file
        File::put($path, $this->getStub($model));

        // Show a success message
        $this->info('The validation file was created successfully.');
    }

    // Define a method to get the stub content
    protected function getStub($model)
    {
        // Get the stub file path
        $stub = base_path('stubs/validation.stub');

        // Get the stub content
        $content = File::get($stub);

        // Replace the placeholders with the model name
        $content = str_replace('{{model}}', $model, $content);

        // Return the stub content
        return $content;
    }
}
