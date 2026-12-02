<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('family_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedTinyInteger('min_students')->default(3);
            $table->unsignedTinyInteger('max_students')->default(5);
            $table->decimal('discount_percent', 5, 2);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('assignments', function (Blueprint $table) {
            $table->foreignId('family_package_id')->nullable()->constrained('family_packages')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('assignments', function (Blueprint $table) {
            $table->dropForeignIdFor(\App\Models\FamilyPackage::class);
            $table->dropColumn('family_package_id');
        });
        Schema::dropIfExists('family_packages');
    }
};
