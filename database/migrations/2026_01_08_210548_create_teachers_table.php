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
        Schema::create('teachers', function (Blueprint $table) {
            $table->id('id_guru');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('nama_guru');
            $table->string('email')->unique();
            $table->string('nip')->unique();
            $table->foreignId('id_kelas')->constrained('school_classes', 'id_kelas')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
