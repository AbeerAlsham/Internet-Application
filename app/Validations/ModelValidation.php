<?php

namespace App\Validations;

abstract class ModelValidation
{
    // Define the abstract methods for the validation rules
    abstract public function rules();
    abstract public function createRules();
    abstract public function updateRules();
    abstract public function deleteRules();

    // Define a protected property to store the model
    protected $model;

    // Define a constructor to accept the model as a parameter
    public function __construct($model)
    {
        $this->model = $model;
    }

    // Define the concrete method for the rule binding
    public function getRule($event): array
    {
        // Get the common rules
        $rules = $this->rules();

        // Get the event-specific rules
        // If the event is not delete, get the event rules
        if ($event != 'delete') {
            $eventRules = $this->{$event . 'Rules'}();
            // Merge the common rules with the event-specific rules
            $rules = array_merge_recursive($rules, $eventRules);
        }

        // Return the merged rules
        return $rules;
    }
}
