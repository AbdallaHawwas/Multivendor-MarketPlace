<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->unique()->after('email');
            $table->timestamp('phone_verified_at')->nullable()->after('phone');
            $table->string('avatar')->nullable()->after('phone_verified_at');
            $table->string('role')->default('user')->after('avatar');
            $table->string('type')->default('individual')->after('role');
            $table->foreignId('city_id')->nullable()->after('type');
            $table->boolean('is_verified')->default(false)->after('city_id');
            $table->unsignedInteger('reputation_score')->default(0)->after('is_verified');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'phone_verified_at',
                'avatar',
                'role',
                'type',
                'city_id',
                'is_verified',
                'reputation_score',
            ]);
        });
    }
};
