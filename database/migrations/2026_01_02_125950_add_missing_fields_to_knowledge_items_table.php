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
        Schema::table('knowledge_items', function (Blueprint $table) {

            // Content
            $table->text('content')->nullable()->after('summary');

            // File info
            $table->string('file_path')->nullable()->after('content');
            $table->string('file_type')->nullable()->after('file_path');
            $table->unsignedBigInteger('file_size')->nullable()->after('file_type');

            // Versioning
            $table->unsignedInteger('version')->default(1)->after('status');
            $table->unsignedBigInteger('parent_id')->nullable()->after('version');

            // Workflow
            $table->unsignedBigInteger('reviewed_by')->nullable()->after('created_by');
            $table->timestamp('submitted_at')->nullable()->after('status');
            $table->timestamp('reviewed_at')->nullable()->after('submitted_at');
            $table->timestamp('published_at')->nullable()->after('reviewed_at');
            $table->text('rejection_reason')->nullable()->after('published_at');

            // Relations
            $table->unsignedBigInteger('client_id')->nullable()->after('project_id');
            $table->unsignedBigInteger('region_office_id')->nullable()->after('client_id');
        });
    }

    public function down(): void
    {
        Schema::table('knowledge_items', function (Blueprint $table) {
            $table->dropColumn([
                'content',
                'file_path',
                'file_type',
                'file_size',
                'version',
                'parent_id',
                'reviewed_by',
                'submitted_at',
                'reviewed_at',
                'published_at',
                'rejection_reason',
                'client_id',
                'region_office_id',
            ]);
        });
    }

};
