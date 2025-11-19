<?php

use Concept7\StatamicMultitenancy\Models\Tenant;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenantables', function (Blueprint $table) {
            $table->foreignIdFor(Tenant::class)
                ->constrained();
            $table->morphs('tenantable');
            $table->jsonb('data')->nullable();
            $table->timestamps();
        });
    }
};
