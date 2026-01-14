<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // For SQLite, we need to recreate the table to change enum values
        // Since SQLite doesn't support ALTER TABLE for enum changes
        
        // Create temporary table with new enum values
        Schema::create('audit_logs_temp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('knowledge_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('audited_by')->constrained('users')->cascadeOnDelete();
            $table->enum('action', ['approved', 'rejected', 'commented', 'submitted', 'published', 'archived']);
            $table->text('comment')->nullable();
            $table->timestamps();
        });

        // Copy existing data (if any)
        DB::statement('INSERT INTO audit_logs_temp SELECT * FROM audit_logs');

        // Drop old table
        Schema::dropIfExists('audit_logs');

        // Rename temp table
        Schema::rename('audit_logs_temp', 'audit_logs');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to original enum values
        Schema::create('audit_logs_temp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('knowledge_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('audited_by')->constrained('users')->cascadeOnDelete();
            $table->enum('action', ['approved', 'rejected', 'commented']);
            $table->text('comment')->nullable();
            $table->timestamps();
        });

        // Copy data back (filtering out invalid actions)
        DB::statement("INSERT INTO audit_logs_temp SELECT * FROM audit_logs WHERE action IN ('approved', 'rejected', 'commented')");

        Schema::dropIfExists('audit_logs');
        Schema::rename('audit_logs_temp', 'audit_logs');
    }
};
