<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'superadmin') DEFAULT 'admin'");

        Schema::table('users', function (Blueprint $table) {
            $table->enum('plan', ['free', 'growth', 'agency'])->default('free')->after('role');
            $table->enum('account_status', ['active', 'suspended'])->default('active')->after('plan');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['plan', 'account_status']);
        });
        DB::statement("ALTER TABLE users MODIFY role ENUM('admin') DEFAULT 'admin'");
    }
};
