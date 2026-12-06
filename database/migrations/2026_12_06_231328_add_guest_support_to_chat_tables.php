<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chat_conversations', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();
            $table->string('guest_token', 64)->nullable()->unique()->after('user_id');
            $table->string('guest_name', 100)->nullable()->after('guest_token');
        });

        Schema::table('chat_messages', function (Blueprint $table) {
            $table->foreignId('sender_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('chat_messages', function (Blueprint $table) {
            $table->foreignId('sender_id')->nullable(false)->change();
        });

        Schema::table('chat_conversations', function (Blueprint $table) {
            $table->dropColumn(['guest_token', 'guest_name']);
            $table->foreignId('user_id')->nullable(false)->change();
        });
    }
};