<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 30)->nullable()->after('email');
            $table->enum('status', ['active', 'inactive'])->default('active')->after('password');
            $table->string('user_type', 30)->default('employee')->after('status');
            $table->unsignedBigInteger('employee_id')->nullable()->after('user_type');
            $table->unsignedBigInteger('client_id')->nullable()->after('employee_id');
            $table->timestamp('last_login_at')->nullable()->after('remember_token');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'status',
                'user_type',
                'employee_id',
                'client_id',
                'last_login_at',
            ]);
        });
    }
};
