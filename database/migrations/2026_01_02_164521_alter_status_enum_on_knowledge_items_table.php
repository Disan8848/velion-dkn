<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $driver = DB::getDriverName();
        
        if ($driver === 'sqlite') {
            // SQLite doesn't support MODIFY or ENUM constraints
            // Since SQLite stores ENUMs as TEXT and doesn't enforce them,
            // we can skip the migration for SQLite
            // The application code will handle validation of the status values
            // This is safe because SQLite already allows any text value in the column
        } else {
            // For MySQL/MariaDB
            DB::statement("
                ALTER TABLE knowledge_items
                MODIFY status ENUM(
                    'draft',
                    'pending_review',
                    'published',
                    'rejected',
                    'archived'
                ) NOT NULL DEFAULT 'draft'
            ");
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();
        
        if ($driver === 'sqlite') {
            // For SQLite, no-op since we didn't change anything
        } else {
            DB::statement("
                ALTER TABLE knowledge_items
                MODIFY status ENUM('draft','published')
                NOT NULL DEFAULT 'draft'
            ");
        }
    }
};
