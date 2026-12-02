<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE classroom_materials MODIFY type ENUM('document','video','youtube','image','link','assignment') NOT NULL DEFAULT 'document'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE classroom_materials MODIFY type ENUM('document','video','image','link','assignment') NOT NULL DEFAULT 'document'");
    }
};
