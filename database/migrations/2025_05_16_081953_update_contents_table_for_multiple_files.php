<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contents', function (Blueprint $table) {
            // Drop the existing file_path column
            $table->dropColumn('file_path');
            // Add a new file_paths JSON column
            $table->json('file_paths')->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('contents', function (Blueprint $table) {
            $table->dropColumn('file_paths');
            $table->string('file_path')->nullable()->after('description');
        });
    }
};