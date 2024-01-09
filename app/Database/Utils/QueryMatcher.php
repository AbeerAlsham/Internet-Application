<?php


namespace App\Database\Utils;


class QueryMatcher
{
    // a simple function to check select query if it acceptable or not
    public static function checkQueryAcceptable($query)
    {
        // Convert the query to lowercase
        $query = strtolower($query);

        return !(strpos($query, "for update") !== false || strpos($query, "share mode") !== false);
    }

    // a simple function to parse the query and get the table name
    public static function parseQuery($query): ?string
    {
        $matches = [];
        $pattern = '/from\s+([^\s;]+)/i'; // Regular expression pattern to match the table name after "FROM"

        if (preg_match($pattern, $query, $matches)) {
            $tableName = $matches[1];
            $tableName = trim($tableName, "'`\""); // Remove quotation marks

            if (str_contains($tableName, '.')) {
                $parts = explode('.', $tableName);
                return $parts[0];
            } else {
                return $tableName;
            }
        }
        return null; // return null if no table name is found
    }

    // a function to parse the query and get the related tables
    public static function parseQueryRelations($query): ?array
    {
        $relatedTables = [];
        $pattern = '/join\s+([^\s;]+)/i'; // Regular expression pattern to match the table name after "JOIN"

        if (preg_match_all($pattern, $query, $matches)) {
            foreach ($matches[1] as $match) {
                $tableName = trim($match, "'`\""); // Remove quotation marks

                if (str_contains($tableName, '.')) {
                    $parts = explode('.', $tableName);
                    $relatedTables[] = $parts[0];
                } else {
                    $relatedTables[] = $tableName;
                }
            }
        }
        return $relatedTables; // return an array of related tables or an empty array if none is found
    }

    // a function to parse the query and get the table name for insert, update, delete queries
    public static function parseChangeQuery($query): ?string
    {
        $matches = [];
        $pattern = '/(insert|update|delete)\s+(?:into|from|)\s+([^\s;]+)/i'; // Regular expression pattern to match the table name after insert, update, delete

        if (preg_match($pattern, $query, $matches)) {
            $tableName = $matches[2];
            $tableName = trim($tableName, "'`\""); // Remove quotation marks

            if (str_contains($tableName, '.')) {
                $parts = explode('.', $tableName);
                return $parts[0];
            } else {
                return $tableName;
            }
        }
        return null; // return null if no table name is found
    }
}
