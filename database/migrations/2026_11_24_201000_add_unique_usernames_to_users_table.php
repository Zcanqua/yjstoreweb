<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 30)->nullable();
        });

        $usedUsernames = [];

        DB::table('users')
            ->select(['id', 'name'])
            ->orderBy('id')
            ->get()
            ->each(function (object $user) use (&$usedUsernames): void {
                $base = Str::slug((string) $user->name, '_');
                $base = $base !== '' ? substr($base, 0, 30) : 'user_'.$user->id;
                $username = $base;
                $suffix = 2;

                while (isset($usedUsernames[$username])) {
                    $suffixText = '_'.$suffix++;
                    $username = substr($base, 0, 30 - strlen($suffixText)).$suffixText;
                }

                $usedUsernames[$username] = true;
                DB::table('users')->where('id', $user->id)->update([
                    'username' => $username,
                ]);
            });

        Schema::table('users', function (Blueprint $table) {
            $table->string('name')->nullable()->change();
            $table->string('username', 30)->nullable(false)->change();
            $table->unique('username');
        });
    }

    public function down(): void
    {
        DB::table('users')
            ->whereNull('name')
            ->update(['name' => DB::raw('username')]);

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_username_unique');
            $table->dropColumn('username');
            $table->string('name')->nullable(false)->change();
        });
    }
};
