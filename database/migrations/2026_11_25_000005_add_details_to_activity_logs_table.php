<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            // Login dan logout tidak punya subjek model
            $table->string('subject_type')->nullable()->change();
            $table->unsignedBigInteger('subject_id')->nullable()->change();

            $table->string('description')->nullable()->after('action');
            $table->string('location')->nullable()->after('description');
            $table->string('ip_address', 45)->nullable()->after('location');
        });
    }

    public function down(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropColumn(['description', 'location', 'ip_address']);
        });
    }
};
