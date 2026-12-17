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
        Schema::table('users', function (Blueprint $table): void {
            $table->string('role', 30)->default('student')->after('email')->index();
            $table->string('nickname', 50)->nullable()->after('role');
            $table->string('phone', 30)->nullable()->after('nickname');
            $table->string('grade', 30)->nullable()->after('phone');
            $table->date('birthday')->nullable()->after('grade');
            $table->string('school', 100)->nullable()->after('birthday');
            $table->string('dream', 100)->nullable()->after('school');
            $table->string('avatar')->nullable()->after('dream');
            $table->json('favorite_topics')->nullable()->after('avatar');
            $table->unsignedInteger('stars')->default(0)->after('favorite_topics');
            $table->unsignedInteger('streak_days')->default(1)->after('stars');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'role',
                'nickname',
                'phone',
                'grade',
                'birthday',
                'school',
                'dream',
                'avatar',
                'favorite_topics',
                'stars',
                'streak_days',
            ]);
        });
    }
};
