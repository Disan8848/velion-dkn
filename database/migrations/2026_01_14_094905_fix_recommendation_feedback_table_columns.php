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
        $driver = DB::getDriverName();
        
        if ($driver === 'sqlite') {
            // SQLite doesn't support renaming columns, so we need to recreate the table
            DB::statement('PRAGMA foreign_keys = OFF');
            
            // Create new table with correct column names
            DB::statement('
                CREATE TABLE recommendation_feedback_new (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    user_id INTEGER NOT NULL,
                    knowledge_item_id INTEGER NOT NULL,
                    type TEXT NOT NULL CHECK (type IN ("useful", "not_relevant")),
                    created_at TIMESTAMP NULL,
                    updated_at TIMESTAMP NULL,
                    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                    FOREIGN KEY (knowledge_item_id) REFERENCES knowledge_items(id) ON DELETE CASCADE
                )
            ');
            
            // Copy data from old table (mapping recommendation_id to knowledge_item_id and feedback to type)
            DB::statement('
                INSERT INTO recommendation_feedback_new (id, user_id, knowledge_item_id, type, created_at, updated_at)
                SELECT id, user_id, recommendation_id, feedback, created_at, updated_at
                FROM recommendation_feedback
            ');
            
            // Drop old table
            Schema::dropIfExists('recommendation_feedback');
            
            // Rename new table
            DB::statement('ALTER TABLE recommendation_feedback_new RENAME TO recommendation_feedback');
            
            DB::statement('PRAGMA foreign_keys = ON');
        } else {
            // For MySQL/MariaDB
            Schema::table('recommendation_feedback', function (Blueprint $table) {
                $table->renameColumn('recommendation_id', 'knowledge_item_id');
                $table->renameColumn('feedback', 'type');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = DB::getDriverName();
        
        if ($driver === 'sqlite') {
            // Revert back
            DB::statement('PRAGMA foreign_keys = OFF');
            
            DB::statement('
                CREATE TABLE recommendation_feedback_old (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    user_id INTEGER NOT NULL,
                    recommendation_id INTEGER NOT NULL,
                    feedback TEXT NOT NULL CHECK (feedback IN ("useful", "not_relevant")),
                    created_at TIMESTAMP NULL,
                    updated_at TIMESTAMP NULL,
                    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                    FOREIGN KEY (recommendation_id) REFERENCES knowledge_items(id) ON DELETE CASCADE
                )
            ');
            
            DB::statement('
                INSERT INTO recommendation_feedback_old (id, user_id, recommendation_id, feedback, created_at, updated_at)
                SELECT id, user_id, knowledge_item_id, type, created_at, updated_at
                FROM recommendation_feedback
            ');
            
            Schema::dropIfExists('recommendation_feedback');
            DB::statement('ALTER TABLE recommendation_feedback_old RENAME TO recommendation_feedback');
            
            DB::statement('PRAGMA foreign_keys = ON');
        } else {
            Schema::table('recommendation_feedback', function (Blueprint $table) {
                $table->renameColumn('knowledge_item_id', 'recommendation_id');
                $table->renameColumn('type', 'feedback');
            });
        }
    }
};
