<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('school', 140);
            $table->unsignedInteger('bonus_points')->default(0);
            $table->unsignedTinyInteger('questions_per_level')->default(3);
            $table->timestamp('last_login_at')->nullable();
            $table->timestamps();

            $table->unique(['name', 'school']);
        });

        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->nullable()->unique();
            $table->string('subject', 30)->index(); // matematika | bahasa | inggris
            $table->unsignedTinyInteger('level')->index(); // 1 | 2 | 3
            $table->string('topic', 60)->default('Umum');
            $table->text('question');
            $table->json('options');
            $table->unsignedTinyInteger('correct_index');
            $table->json('steps');
            $table->boolean('is_custom')->default(false);
            $table->foreignId('teacher_id')->nullable()->constrained('teachers')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('subject', 30)->index();
            $table->unsignedTinyInteger('level');
            $table->string('title', 140);
            $table->text('summary');
            $table->json('points');
            $table->text('example');
            $table->timestamps();
        });

        Schema::create('game_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->string('subject', 30)->index(); // matematika | bahasa | inggris | mixed
            $table->unsignedTinyInteger('level')->default(0); // 0 untuk Misi Gabungan
            $table->boolean('is_mixed')->default(false);
            $table->unsignedSmallInteger('correct_count');
            $table->unsignedSmallInteger('wrong_count');
            $table->unsignedSmallInteger('total_questions');
            $table->unsignedTinyInteger('percentage');
            $table->unsignedInteger('points')->default(0);
            $table->unsignedSmallInteger('best_combo')->default(0);
            $table->unsignedInteger('duration_sec')->default(0);
            $table->boolean('passed')->default(false);
            $table->json('answers')->nullable();
            $table->timestamps();
        });

        Schema::create('teacher_material_reads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->foreignId('material_id')->constrained('materials')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['teacher_id', 'material_id']);
        });

        Schema::create('teacher_mission_claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->string('mission_key', 50);
            $table->unsignedInteger('reward')->default(0);
            $table->timestamps();

            $table->unique(['teacher_id', 'mission_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teacher_mission_claims');
        Schema::dropIfExists('teacher_material_reads');
        Schema::dropIfExists('game_scores');
        Schema::dropIfExists('materials');
        Schema::dropIfExists('questions');
        Schema::dropIfExists('teachers');
    }
};
