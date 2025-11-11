<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelas', 100)->unique();
            $table->string('wali_kelas', 255);
            $table->string('ruang_kelas', 50);
            $table->timestamps();
            $table->softDeletes();
        });

    }


    public function down(): void
    {
        Schema::table('kelas', function (Blueprint $table) {
            $table->softDeletes();
        });
    }
};
