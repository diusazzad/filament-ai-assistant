<?php

use App\Domains\AIAssistant\Tools\DatabaseExplorerTool;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;

uses(Tests\TestCase::class, RefreshDatabase::class);

test('database explorer tool can list tables', function () {
    $tool = new DatabaseExplorerTool();
    
    $result = $tool->handle([]);
    
    expect($result)->toHaveKey('tables');
    expect($result['tables'])->toBeArray();
});

test('database explorer tool can get table details', function () {
    $tool = new DatabaseExplorerTool();
    
    // Using 'users' table which always exists in Laravel
    $result = $tool->handle(['table_name' => 'users']);
    
    expect($result)->toHaveKey('table', 'users');
    expect($result)->toHaveKey('columns');
    expect($result['columns'])->toContain('id', 'email', 'name');
});

test('database explorer tool returns error for non-existent table', function () {
    $tool = new DatabaseExplorerTool();
    
    $result = $tool->handle(['table_name' => 'non_existent_table']);
    
    expect($result)->toHaveKey('error');
});
