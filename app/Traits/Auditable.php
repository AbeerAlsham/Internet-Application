<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

trait Auditable
{
    // The attributes that should be audited.
//    protected array $auditableAttributes = [];

    // The events that should trigger an audit.
    protected array $auditableEvents = ['created', 'updated', 'deleted'];

    // The user model that is associated with the audits.
    protected string $userModel = 'App\Models\User';

    // The user foreign key that is used in the audits table.
    protected string $userForeignKey = 'user_id';

    // Boot the trait and add the event listeners.
    public static function bootAuditable()
    {
        static::created(function (Model $model) {
            $model->audit('created');
        });

        static::updated(function (Model $model) {
            $model->audit('updated');
        });

        static::deleted(function (Model $model) {
            $model->audit('deleted');
        });
    }

    // Get the audits for the model.
    public function audits()
    {
        return $this->morphMany('App\Models\Audit', 'auditable');
    }

    // Get the user that is associated with the audit.
    public function user()
    {
        return $this->belongsTo($this->userModel, $this->userForeignKey);
    }

    // Create an audit record for the model.
    protected function audit($event)
    {
        // Check if the event is auditable.
        if (!in_array($event, $this->auditableEvents)) {
            return;
        }

        // Get the old and new values of the model attributes.
        $oldValues = null;
        $newValues = null;

        if ($event == 'created') {
            $newValues = $this->getAuditableAttributes();
        } elseif ($event == 'updated') {
            // Loop through the auditable attributes and get the original values.
            $oldValues = [];
            foreach ($this->auditableAttributes as $attribute) {
                $oldValues[$attribute] = $this->getOriginal($attribute);
            }
            $newValues = $this->getAuditableAttributes();
        } elseif ($event == 'deleted') {
            $oldValues = $this->getAuditableAttributes();
        }

        // Create the audit record with the metadata.
        $this->audits()->create([
            $this->userForeignKey => Auth::id(),
            'event' => $event,
            'old_values' => json_encode($oldValues),
            'new_values' => json_encode($newValues),
            'url' => Request::fullUrl(),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'tags' => $this->getAuditTags(),
        ]);
    }

    // Get the auditable attributes of the model.
    protected function getAuditableAttributes()
    {
        // If no attributes are specified, return all the attributes.
        if (empty($this->auditableAttributes)) {
            return $this->attributes;
        }

        // Otherwise, return only the specified attributes.
        return $this->only($this->auditableAttributes);
    }

    // Get the tags for the audit record.
    protected function getAuditTags()
    {
        // By default, return null.
        return null;
    }

    // Get the metadata of the audit record.
    public function getMetadata()
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'event' => $this->event,
            'auditable_type' => $this->auditable_type,
            'auditable_id' => $this->auditable_id,
            'url' => $this->url,
            'ip_address' => $this->ip_address,
            'user_agent' => $this->user_agent,
            'tags' => $this->tags,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }

    // Get the modified properties of the auditable model.
    public function getModified()
    {
        // Decode the old and new values from JSON.
        $oldValues = json_decode($this->old_values, true);
        $newValues = json_decode($this->new_values, true);

        // Initialize an empty array for the modified properties.
        $modified = [];

        // Loop through the new values and compare them with the old values.
        foreach ($newValues as $key => $value) {
            // If the value is different from the old value, add it to the modified array.
            if (!array_key_exists($key, $oldValues) || $value != $oldValues[$key]) {
                $modified[$key] = [
                    'old' => $oldValues[$key] ?? null,
                    'new' => $value,
                ];
            }
        }

        // Return the modified array.
        return $modified;
    }
}
