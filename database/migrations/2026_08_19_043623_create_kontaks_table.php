<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('kontaks', function (Blueprint $table) {
        $table->id();
        // Tambahkan baris ini untuk relasi ke tabel users
        $table->foreignId('user_id')->constrained()->cascadeOnDelete(); 
        
        $table->string('nama', 100);
        $table->string('no_telepon', 20);
        $table->string('alamat', 150);
        $table->timestamps();
    });
}
    public function down(): void
    {
        Schema::dropIfExists('kontaks');
    }
};