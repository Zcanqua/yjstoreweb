<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name')->unique();
            $table->string('description');
            $table->string('currency');
            $table->string('player_id_label');
            $table->string('secondary_id_label')->nullable();
            $table->string('logo_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $now = now();
        DB::table('games')->insert([
            ['slug' => 'mobile-legends', 'name' => 'Mobile Legends', 'description' => 'Diamond MLBB', 'currency' => 'Diamonds', 'player_id_label' => 'User ID', 'secondary_id_label' => 'Zone ID', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['slug' => 'free-fire', 'name' => 'Free Fire', 'description' => 'Diamond Free Fire', 'currency' => 'Diamonds', 'player_id_label' => 'Player ID', 'secondary_id_label' => null, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['slug' => 'roblox', 'name' => 'Roblox', 'description' => 'Robux dan item Roblox', 'currency' => 'Robux', 'player_id_label' => 'Username Roblox', 'secondary_id_label' => null, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['slug' => 'pubg-mobile', 'name' => 'PUBG Mobile', 'description' => 'Unknown Cash PUBG Mobile', 'currency' => 'UC', 'player_id_label' => 'Character ID', 'secondary_id_label' => null, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['slug' => 'genshin-impact', 'name' => 'Genshin Impact', 'description' => 'Genesis Crystal', 'currency' => 'Genesis Crystals', 'player_id_label' => 'UID', 'secondary_id_label' => 'Server', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
