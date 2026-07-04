<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name_ar');
            $table->string('name_en');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->string('currency', 3)->default('SAR');
            $table->unsignedInteger('duration_days');
            $table->unsignedInteger('max_listings')->nullable();
            $table->unsignedInteger('featured_credits')->default(0);
            $table->unsignedInteger('bump_credits')->default(0);
            $table->json('features')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::table('vendors', function (Blueprint $table) {
            $table->foreignId('subscription_plan_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
            $table->timestamp('subscription_expires_at')->nullable()->after('subscription_plan_id');
        });
    }

    public function down(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->dropConstrainedForeignId('subscription_plan_id');
            $table->dropColumn('subscription_expires_at');
        });

        Schema::dropIfExists('subscription_plans');
    }
};
