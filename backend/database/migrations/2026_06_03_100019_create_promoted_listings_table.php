<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Schema::create('promoted_listings', function (Blueprint $table) {
        //     $table->id();
        //     $table->foreignId('listing_id')->constrained()->cascadeOnDelete();
        //     $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        //     $table->string('type');
        //     $table->timestamp('starts_at');
        //     $table->timestamp('ends_at');
        //     $table->unsignedBigInteger('payment_id')->nullable();
        //     $table->timestamps();

        //     $table->index(['listing_id', 'type', 'ends_at']);
        // });
    }

    public function down(): void
    {
        Schema::dropIfExists('promoted_listings');
    }
};
