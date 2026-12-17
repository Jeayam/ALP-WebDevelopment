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
        Schema::create('materials', function (Blueprint $table): void {
            $table->id();
            $table->string('title', 150);
            $table->string('status', 20)->default('pending')->index();
            $table->string('image_key', 50)->default('water-cycle');
            $table->string('image_alt', 150)->default('Pratinjau materi');
            $table->string('pages_meta', 80)->default('Teks: 6 Halaman');
            $table->string('diagrams_meta', 80)->default('Diagram: 3 Tahap');
            $table->string('published_meta', 80)->default('Terbit untuk Siswa');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
