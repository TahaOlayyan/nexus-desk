<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->string('category', 50)->change();
            $table->string('status', 50)->default('Operational')->change();
        });

        // Non-destructively map legacy asset status labels to unified Sprint 3 status badges
        DB::table('assets')->where('status', 'Active')->update(['status' => 'Operational']);
        DB::table('assets')->where('status', 'Under Maintenance')->update(['status' => 'Maintenance']);
        DB::table('assets')->where('status', 'Retired')->update(['status' => 'Faulty']);
    }

    public function down(): void
    {
        DB::table('assets')->where('status', 'Operational')->update(['status' => 'Active']);
        DB::table('assets')->where('status', 'Maintenance')->update(['status' => 'Under Maintenance']);
        DB::table('assets')->where('status', 'Faulty')->update(['status' => 'Retired']);
        DB::table('assets')->where('category', 'Security')->update(['category' => 'Network']);

        Schema::table('assets', function (Blueprint $table) {
            $table->enum('category', ['Hardware', 'Software', 'Network'])->change();
            $table->enum('status', ['Active', 'Under Maintenance', 'Retired'])->default('Active')->change();
        });
    }
};
