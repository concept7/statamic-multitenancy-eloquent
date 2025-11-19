<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Multitenancy\Contracts\IsTenant;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenantables', function (Blueprint $table) {
            $table->foreignIdFor(app(IsTenant::class))
                ->constrained();
            $table->morphs('tenantable');
            $table->jsonb('data')->nullable();
            $table->timestamps();
        });
    }
};
