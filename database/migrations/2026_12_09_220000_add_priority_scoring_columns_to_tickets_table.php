<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->unsignedTinyInteger('impact')->default(1)->after('priority');
            $table->unsignedTinyInteger('urgency')->default(1)->after('impact');
            $table->unsignedTinyInteger('priority_score')->default(9)->after('urgency');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn(['impact', 'urgency', 'priority_score']);
        });
    }
};
