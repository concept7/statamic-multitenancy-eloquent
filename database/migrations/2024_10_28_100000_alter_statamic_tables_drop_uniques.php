<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Statamic\Eloquent\Database\BaseMigration as Migration;

return new class extends Migration
{
    public function up(): void
    {
        $this->dropUniqueIfExists('sites', 'sites_handle_unique');
        $this->dropUniqueIfExists('trees', 'trees_handle_type_locale_unique');
        $this->dropUniqueIfExists('collections', 'collections_handle_unique');
        $this->dropUniqueIfExists('taxonomy_terms', 'taxonomy_terms_slug_taxonomy_site_unique');
    }

    private function dropUniqueIfExists(string $table, string $index): void
    {
        $table = $this->prefix($table);

        $indexes = Schema::getIndexes($table);

        $exists = collect($indexes)->contains(fn ($idx) => $idx['name'] === $index);

        if ($exists) {
            Schema::table($table, function (Blueprint $blueprint) use ($index) {
                $blueprint->dropUnique($index);
            });
        }
    }
};
