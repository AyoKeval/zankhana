<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tbl_books', function (Blueprint $table) {
            $table->decimal('similarity_score', 5, 2)->nullable()->after('published_at');
            $table->enum('plagiarism_status', ['pending', 'cleared', 'flagged'])->default('pending')->after('similarity_score');
            $table->text('plagiarism_notes')->nullable()->after('plagiarism_status');
            $table->timestamp('plagiarism_checked_at')->nullable()->after('plagiarism_notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tbl_books', function (Blueprint $table) {
            $table->dropColumn([
                'similarity_score',
                'plagiarism_status',
                'plagiarism_notes',
                'plagiarism_checked_at',
            ]);
        });
    }
};
