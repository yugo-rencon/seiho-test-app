<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE study_attempts MODIFY score DECIMAL(6, 1) UNSIGNED NOT NULL DEFAULT 0');
        DB::statement('ALTER TABLE study_attempt_answers MODIFY points_awarded DECIMAL(5, 1) UNSIGNED NOT NULL DEFAULT 0');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE study_attempt_answers MODIFY points_awarded SMALLINT UNSIGNED NOT NULL DEFAULT 0');
        DB::statement('ALTER TABLE study_attempts MODIFY score SMALLINT UNSIGNED NOT NULL DEFAULT 0');
    }
};
