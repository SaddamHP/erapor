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
        Schema::create('formative_scores', function (Blueprint $table) {
            $table->id('id_formatif');
            $table->foreignId('id_siswa')->constrained('students', 'id_siswa')->cascadeOnDelete();
            $table->foreignId('id_tp')->constrained('learning_objectives', 'id_tp')->cascadeOnDelete();
            $table->foreignId('id_subject')->constrained('subjects', 'id_subject')->cascadeOnDelete();
            $table->foreignId('semester_id')->constrained()->cascadeOnDelete();
            $table->integer('nilai');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formative_scores');
    }
};
