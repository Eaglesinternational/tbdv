<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', fn (Blueprint $table) => $table->string('currency', 10)->default('USD')->change());
        DB::table('payments')->where('currency', 'NGN')->update(['currency' => 'USD']);
    }

    public function down(): void
    {
        Schema::table('payments', fn (Blueprint $table) => $table->string('currency', 10)->default('NGN')->change());
    }
};
