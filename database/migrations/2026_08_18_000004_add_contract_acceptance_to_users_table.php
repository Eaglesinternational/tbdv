<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('contract_accepted_at')->nullable()->after('avatar');
            $table->string('contract_signed_name')->nullable()->after('contract_accepted_at');
            $table->string('contract_version', 50)->nullable()->after('contract_signed_name');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['contract_accepted_at', 'contract_signed_name', 'contract_version']);
        });
    }
};
