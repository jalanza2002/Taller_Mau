<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('status', ['active', 'inactive'])
                ->default('active')
                ->after('role');
        });

        DB::statement("
            ALTER TABLE users
            MODIFY role ENUM('super_admin', 'admin', 'mechanic')
            NOT NULL DEFAULT 'mechanic'
        ");

        DB::table('users')
            ->where('email', 'admin@tallermau.com')
            ->update(['role' => 'super_admin']);
    }

    public function down(): void
    {
        DB::table('users')
            ->where('role', 'super_admin')
            ->update(['role' => 'admin']);

        DB::statement("
            ALTER TABLE users
            MODIFY role ENUM('admin', 'mechanic')
            NOT NULL DEFAULT 'mechanic'
        ");

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};