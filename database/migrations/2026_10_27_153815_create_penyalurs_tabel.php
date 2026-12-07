<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penyalurs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lembaga');
            $table->string('bidang');
            $table->text('alamat');
            $table->string('kontak');
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyalurs');
    }
};
