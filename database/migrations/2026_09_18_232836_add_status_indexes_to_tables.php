<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->index('status');
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->index('status');
        });

        Schema::table('quotes', function (Blueprint $table) {
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });

        Schema::table('quotes', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });
    }
};