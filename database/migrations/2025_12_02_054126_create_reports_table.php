<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();

            // relasi user
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // relasi lokasi
            $table->foreignId('location_id')->constrained('locations')->onDelete('cascade');

            // data utama
            $table->integer('water_height');          // ketinggian air (cm)
            $table->string('risk_status');            // Tinggi / Sedang / Rendah
            $table->text('description')->nullable();  // deskripsi
            $table->string('evidence_path')->nullable(); // foto bukti

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
