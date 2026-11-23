<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('projects')) {
            Schema::table('projects', function (Blueprint $table) {
                if (!Schema::hasColumn('projects', 'client')) {
                    $table->string('client')->nullable();
                }
                if (!Schema::hasColumn('projects', 'location')) {
                    $table->string('location')->nullable();
                }
                if (!Schema::hasColumn('projects', 'surface')) {
                    $table->string('surface')->nullable();
                }
                if (!Schema::hasColumn('projects', 'year')) {
                    $table->string('year')->nullable();
                }
                if (!Schema::hasColumn('projects', 'duration')) {
                    $table->string('duration')->nullable();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('projects')) {
            Schema::table('projects', function (Blueprint $table) {
                if (Schema::hasColumn('projects', 'duration')) {
                    $table->dropColumn('duration');
                }
            });
        }
    }
};
