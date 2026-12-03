<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pet_id')->constrained()->cascadeOnDelete();
            $table->foreignId('room_id')->constrained()->restrictOnDelete();

            $table->date('tgl_masuk');
            $table->date('tgl_keluar');
            $table->unsignedInteger('total_harga')->default(0);
            $table->string('status', 20)->default('pending')->index();
            $table->text('catatan')->nullable();

            // Diisi saat booking dibatalkan (kebijakan refund)
            $table->unsignedTinyInteger('refund_persen')->nullable();
            $table->unsignedInteger('jumlah_refund')->nullable();
            $table->timestamp('dibatalkan_pada')->nullable();

            $table->timestamps();

            $table->index(['room_id', 'tgl_masuk', 'tgl_keluar']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};