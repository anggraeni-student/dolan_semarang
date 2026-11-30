<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->string('parking_info')->nullable()->after('body');
            $table->string('access_info')->nullable()->after('parking_info');
            $table->json('media')->nullable()->after('access_info');
        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropColumn(['parking_info', 'access_info', 'media']);
        });
    }
};