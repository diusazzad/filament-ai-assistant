<?php

namespace App\Domains\AIAssistant\Tools;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseExplorerTool extends BaseTool
{
    public function getName(): string
    {
        return 'explore_database';
    }

    public function getDescription(): string
    {
        return 'Retrieve information about the database schema, table names, and record counts to help answer questions about data.';
    }

    public function getParameters(): array
    {
        return [
            'table_name' => [
                'type' => 'string',
                'description' => 'Optional table name to get detailed column info and count. If empty, returns list of all tables.',
            ],
        ];
    }

    public function handle(array $arguments): mixed
    {
        $tableName = $arguments['table_name'] ?? null;

        if (!$tableName) {
            return [
                'tables' => Schema::getTableListing(),
                'message' => 'Available tables retrieved. Specify a table name for more details.',
            ];
        }

        if (!Schema::hasTable($tableName)) {
            return ['error' => "Table '{$tableName}' not found."];
        }

        return [
            'table' => $tableName,
            'columns' => Schema::getColumnListing($tableName),
            'total_records' => DB::table($tableName)->count(),
            'recent_records_summary' => DB::table($tableName)->limit(3)->get(),
        ];
    }
}
