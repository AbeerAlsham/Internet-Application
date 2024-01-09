<?php

namespace App\Database\Utils;

class CacheableRegistry
{
    protected static array $tables = [];
    protected static array $relatedTables = [];

    // Register table name as cacheable
    public static function register(string $table)
    {
        // Check if the table name already exists in the tables array
        if (!in_array($table, static::$tables)) {
            static::$tables[] = $table;
        }
    }

    // Check if table name registered
    public static function isRegistered(?string $table): bool
    {
        return  is_null($table) ? false : in_array($table, static::$tables);
    }

    // Register the related tables for a given table
    public static function registerRelated(string $table, array $relatedTables)
    {
        // Check if the table name or the relatedTables array is null
        if (!is_null($table) && !is_null($relatedTables)) {
            // Get the existing array of related tables for the given table name
            $existingRelatedTables = static::$relatedTables[$table] ?? [];

            // Merge the existing array and the new array
            $mergedRelatedTables = array_merge($existingRelatedTables, $relatedTables);

            // Remove any duplicate values from the merged array
            $mergedRelatedTables = array_unique($mergedRelatedTables);

            // Store the merged array as the new value for the given table name
            static::$relatedTables[$table] = $mergedRelatedTables;
        }
    }

    // Get the related tables for a given table if they exist
    public static function getRelated(?string $table): ?array
    {
        // Check if the table name is null
        if (!is_null($table)) {
            return static::$relatedTables[$table] ?? null;
        }
        return null;
    }

    // Get the table name for a given related table 
    public static function getTable(?string $relatedTable): ?string
    {
        // Check if the related table name is null 
        if (!is_null($relatedTable)) {
            // Loop through the relatedTables array 
            foreach (static::$relatedTables as $table => $relatedTables) {
                // Check if the related table name is in the array of related tables for the current table 
                if (in_array($relatedTable, $relatedTables)) {
                    // Return the current table name 
                    return $table;
                }
            }
        } // Return null if no match is found return null; 

        return null;
    }
}
