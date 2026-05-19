<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Statamic\Eloquent\Database\BaseMigration as Migration;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table($this->prefix('addon_settings'), function (Blueprint $table) {
            $table->dropPrimary();
        });

        Schema::table($this->prefix('addon_settings'), function (Blueprint $table) {
            $table->id()->first();
        });
    }
};
