<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add performance indexes to content tables.
     * Each index is added safely — skipped if already exists or table is missing.
     * No $withinTransaction property — not a standard Laravel property.
     */
    public function up(): void
    {
        $indexes = [
            ['subjects',          ['semester_id'],              'idx_subjects_semester'],
            ['units',             ['subject_id'],               'idx_units_subject'],
            ['topics',            ['unit_id'],                  'idx_topics_unit'],
            ['materials',         ['topic_id'],                 'idx_materials_topic'],
            ['questions',         ['topic_id'],                 'idx_questions_topic'],
            ['question_attempts', ['user_id'],                  'idx_qa_user'],
            ['question_attempts', ['question_id'],              'idx_qa_question'],
            ['notes',             ['user_id'],                  'idx_notes_user'],
            ['bookmarks',         ['user_id'],                  'idx_bookmarks_user'],
            ['data_exports',      ['user_id'],                  'idx_de_user'],
            ['data_exports',      ['status', 'created_at'],     'idx_de_status_created'],
            ['support_tickets',   ['user_read', 'admin_replied'], 'idx_st_read_replied'],
            ['announcements',     ['is_active', 'created_at'],  'idx_ann_active_created'],
        ];

        foreach ($indexes as [$table, $cols, $name]) {
            try {
                if (!Schema::hasTable($table)) continue;

                // Check if index already exists in PostgreSQL
                $driver = DB::getDriverName();
                if ($driver === 'pgsql') {
                    $exists = DB::selectOne(
                        "SELECT 1 FROM pg_indexes WHERE schemaname = current_schema() AND tablename = ? AND indexname = ?",
                        [$table, $name]
                    );
                    if ($exists) continue;
                }

                Schema::table($table, function (Blueprint $t) use ($cols, $name) {
                    $t->index($cols, $name);
                });
            } catch (\Throwable $e) {
                // Index may already exist under a different check — skip silently
            }
        }
    }

    public function down(): void
    {
        // Indexes are non-critical — leave in place on rollback
    }
};
