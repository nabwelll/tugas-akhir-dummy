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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Siapa mahasiswanya
            $table->string('title'); // Judul Topik
            $table->text('description')->nullable(); // Deskripsi singkat
            $table->enum('type', ['capstone', 'ta', 'kp']); // Jenisnya apa?
            $table->enum('status', ['draft', 'pending', 'approved', 'rejected'])->default('draft'); // Status pengajuan
            $table->timestamps(); // Mencatat kapan dibuat & diedit
        });
    }
};
