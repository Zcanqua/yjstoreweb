<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('forum_messages', function (Blueprint $table) {
            $table->foreignId('game_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('forum_messages')->whereNull('game_id')->delete();

        Schema::table('forum_messages', function (Blueprint $table) {
            $table->foreignId('game_id')->nullable(false)->change();
        });
    }
};
