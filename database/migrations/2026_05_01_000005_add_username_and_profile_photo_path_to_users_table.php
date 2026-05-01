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
        $hasUsername = Schema::hasColumn('users', 'username');
        $hasProfilePhotoPath = Schema::hasColumn('users', 'profile_photo_path');

        if ($hasUsername && $hasProfilePhotoPath) {
            return;
        }

        Schema::table('users', function (Blueprint $table) use ($hasUsername, $hasProfilePhotoPath) {
            if (! $hasUsername) {
                $table->string('username')->nullable()->unique();
            }

            if (! $hasProfilePhotoPath) {
                $table->string('profile_photo_path', 2048)->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $hasUsername = Schema::hasColumn('users', 'username');
        $hasProfilePhotoPath = Schema::hasColumn('users', 'profile_photo_path');

        if (! $hasUsername && ! $hasProfilePhotoPath) {
            return;
        }

        Schema::table('users', function (Blueprint $table) use ($hasUsername, $hasProfilePhotoPath) {
            if ($hasUsername) {
                $table->dropColumn('username');
            }

            if ($hasProfilePhotoPath) {
                $table->dropColumn('profile_photo_path');
            }
        });
    }
};
