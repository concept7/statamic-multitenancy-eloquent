<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Statamic\Eloquent\Database\BaseMigration as Migration;

return new class extends Migration
{
    /**
     * Installations that ran the earlier drop-uniques migration before it
     * covered taxonomy terms need this one; a fresh installation has already
     * lost the index there, so dropping it again would fail.
     */
    public function up(): void
    {
        if (! Schema::hasIndex($this->prefix('taxonomy_terms'), 'taxonomy_terms_slug_taxonomy_site_unique')) {
            return;
        }

        Schema::table($this->prefix('taxonomy_terms'), function (Blueprint $table) {
            $table->dropUnique('taxonomy_terms_slug_taxonomy_site_unique');
        });
    }
};
