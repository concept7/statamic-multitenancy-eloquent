<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Statamic\Eloquent\Database\BaseMigration as Migration;

return new class extends Migration
{
    public function up(): void
    {
        $table = $this->prefix('forms');

        $indexes = Schema::getIndexes($table);

        $exists = collect($indexes)->contains(fn ($idx) => $idx['name'] === 'forms_handle_unique');

        if ($exists) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropUnique('forms_handle_unique');
            });
        }
    }
};
