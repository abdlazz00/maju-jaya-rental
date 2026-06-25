<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('nik')->unique()->nullable();
            $table->date('birth_date')->nullable();
            $table->string('gender')->nullable(); // male / female
            $table->string('profile_photo')->nullable();
            $table->timestamp('joined_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
        });
    }

    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'address', 'nik', 'birth_date', 'gender', 'profile_photo', 'joined_at', 'is_active']);
            $table->dropSoftDeletes();
        });
    }
};
