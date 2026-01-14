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
            // Disable foreign key constraints temporarily
            DB::statement('PRAGMA foreign_keys = OFF');
            
            // Drop temp table if it exists from a previous failed migration
            DB::statement('DROP TABLE IF EXISTS knowledge_items_new');
            
            // Get all column names in the correct order
            $columns = DB::select("PRAGMA table_info(knowledge_items)");
            $columnNames = array_map(fn($col) => $col->name, $columns);
            $columnList = implode(', ', $columnNames);
            
            // Create new table with updated CHECK constraint
            DB::statement('
                CREATE TABLE knowledge_items_new (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    title TEXT NOT NULL,
                    summary TEXT NOT NULL,
                    status TEXT NOT NULL DEFAULT "draft" CHECK (status IN ("draft", "pending_review", "published", "rejected", "archived")),
                    created_at TIMESTAMP NULL,
                    updated_at TIMESTAMP NULL,
                    content TEXT,
                    created_by INTEGER NOT NULL,
                    project_id INTEGER,
                    version INTEGER DEFAULT 1,
                    parent_id INTEGER,
                    reviewed_by INTEGER,
                    submitted_at TIMESTAMP NULL,
                    reviewed_at TIMESTAMP NULL,
                    published_at TIMESTAMP NULL,
                    rejection_reason TEXT,
                    file_path TEXT,
                    file_type TEXT,
                    file_size INTEGER,
                    client_id INTEGER,
                    region_office_id INTEGER,
                    audit_status TEXT DEFAULT "pending" CHECK (audit_status IN ("pending", "approved", "flagged")),
                    last_audited_at TIMESTAMP NULL,
                    deleted_at TIMESTAMP NULL,
                    FOREIGN KEY (created_by) REFERENCES users(id),
                    FOREIGN KEY (reviewed_by) REFERENCES users(id),
                    FOREIGN KEY (project_id) REFERENCES projects(id),
                    FOREIGN KEY (client_id) REFERENCES clients(id),
                    FOREIGN KEY (region_office_id) REFERENCES region_offices(id)
                )
            ');
            
            // Copy data with explicit column mapping
            $selectColumns = [];
            foreach ($columnNames as $col) {
                $selectColumns[] = $col;
            }
            $selectList = implode(', ', $selectColumns);
            
            DB::statement("
                INSERT INTO knowledge_items_new ($columnList)
                SELECT $selectList FROM knowledge_items
            ");
            
            // Drop old table and rename new one
            Schema::dropIfExists('knowledge_items');
            DB::statement('ALTER TABLE knowledge_items_new RENAME TO knowledge_items');
            
            // Re-enable foreign key constraints
            DB::statement('PRAGMA foreign_keys = ON');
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

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = DB::getDriverName();
        
        if ($driver === 'sqlite') {
            // Revert to original enum values
            DB::statement('
                CREATE TABLE knowledge_items_old (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    title TEXT NOT NULL,
                    summary TEXT NOT NULL,
                    status TEXT NOT NULL DEFAULT "draft" CHECK (status IN ("draft", "published")),
                    created_at TIMESTAMP NULL,
                    updated_at TIMESTAMP NULL,
                    content TEXT,
                    created_by INTEGER NOT NULL,
                    project_id INTEGER,
                    version INTEGER DEFAULT 1,
                    parent_id INTEGER,
                    reviewed_by INTEGER,
                    submitted_at TIMESTAMP NULL,
                    reviewed_at TIMESTAMP NULL,
                    published_at TIMESTAMP NULL,
                    rejection_reason TEXT,
                    file_path TEXT,
                    file_type TEXT,
                    file_size INTEGER,
                    client_id INTEGER,
                    region_office_id INTEGER,
                    audit_status TEXT DEFAULT "pending" CHECK (audit_status IN ("pending", "approved", "flagged")),
                    last_audited_at TIMESTAMP NULL,
                    deleted_at TIMESTAMP NULL,
                    FOREIGN KEY (created_by) REFERENCES users(id),
                    FOREIGN KEY (reviewed_by) REFERENCES users(id),
                    FOREIGN KEY (project_id) REFERENCES projects(id),
                    FOREIGN KEY (client_id) REFERENCES clients(id),
                    FOREIGN KEY (region_office_id) REFERENCES region_offices(id)
                )
            ');
            
            $columns = DB::select("PRAGMA table_info(knowledge_items)");
            $columnNames = array_map(fn($col) => $col->name, $columns);
            $columnList = implode(', ', $columnNames);
            
            DB::statement("
                INSERT INTO knowledge_items_old ($columnList)
                SELECT $columnList FROM knowledge_items 
                WHERE status IN ('draft', 'published')
            ");
            
            Schema::dropIfExists('knowledge_items');
            DB::statement('ALTER TABLE knowledge_items_old RENAME TO knowledge_items');
        } else {
            DB::statement("
                ALTER TABLE knowledge_items
                MODIFY status ENUM('draft','published')
                NOT NULL DEFAULT 'draft'
            ");
        }
    }
};
