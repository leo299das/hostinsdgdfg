<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('creator_applications', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('discord_tag')->nullable();
            $table->string('platform'); // YouTube, Twitch, Instagram, Kick, Discord, Other
            $table->string('channel_url');
            $table->integer('followers_count')->default(0);
            $table->integer('avg_views')->default(0);
            $table->string('content_type')->nullable(); // SMP, PvP, Modded, Dev, Tech
            $table->text('pitch')->nullable();
            $table->string('status')->default('pending'); // pending, approved, declined
            $table->timestamps();
        });

        Schema::create('waitlist_subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('discord_tag')->nullable();
            $table->string('interest')->default('Minecraft & VPS');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('waitlist_subscribers');
        Schema::dropIfExists('creator_applications');
    }
};
