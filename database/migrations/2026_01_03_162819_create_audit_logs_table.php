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
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('knowledge_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('audited_by')->constrained('users')->cascadeOnDelete();

            $table->enum('action', ['approved', 'rejected', 'commented']);
            $table->text('comment')->nullable();

            $table->timestamps();
        });

        Schema::table('knowledge_items', function (Blueprint $table) {
            $table->enum('audit_status', ['pending', 'approved', 'flagged'])
                ->default('pending')
                ->after('status');

            $table->timestamp('last_audited_at')->nullable();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
