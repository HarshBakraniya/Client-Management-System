<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('billing_cycle', ['monthly', 'yearly'])->nullable()->after('plan');
        });

        Schema::table('subscription_requests', function (Blueprint $table) {
            $table->enum('billing_cycle', ['monthly', 'yearly'])->after('requested_plan');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('billing_cycle');
        });
        Schema::table('subscription_requests', function (Blueprint $table) {
            $table->dropColumn('billing_cycle');
        });
    }
};
