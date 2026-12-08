<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->string('employee_code', 50)
                ->nullable()
                ->unique()
                ->after('id');

            $table->string('role', 20)
                ->default('crew')
                ->after('password');

            $table->foreignId('store_id')
                ->nullable()
                ->after('role')
                ->constrained('stores')
                ->nullOnDelete();

            $table->foreignId('crew_division_id')
                ->nullable()
                ->after('store_id')
                ->constrained('crew_divisions')
                ->nullOnDelete();

            $table->string('phone', 30)
                ->nullable()
                ->after('crew_division_id');

            $table->boolean('is_active')
                ->default(true)
                ->after('phone');

            $table->timestamp('last_login_at')
                ->nullable()
                ->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropForeign(['store_id']);
            $table->dropForeign(['crew_division_id']);

            $table->dropColumn([
                'employee_code',
                'role',
                'store_id',
                'crew_division_id',
                'phone',
                'is_active',
                'last_login_at',
            ]);
        });
    }
};
