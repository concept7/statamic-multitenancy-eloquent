<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Statamic\Eloquent\Database\BaseMigration as Migration;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table($this->prefix('taxonomy_terms'), function (Blueprint $table) {
            $table->dropUnique('taxonomy_terms_slug_taxonomy_site_unique');
        });
    }
};
