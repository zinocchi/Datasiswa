<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap', 100);
            $table->string('nisn', 20)->unique();
            $table->string('tempat_lahir', 50);
            $table->date('tanggal_lahir');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('agama', 30);
            $table->string('jurusan', 100);
            $table->string('kelas', 20);
            $table->integer('tahun_masuk');
            $table->string('status', 20);
            $table->string('nama_ayah', 100);
            $table->string('pekerjaan_ayah', 100);
            $table->string('nama_ibu', 100);
            $table->string('pekerjaan_ibu', 100);
            $table->text('alamat_ortu');
            $table->string('telepon_ortu', 20);
            $table->text('alamat_siswa')->nullable();
            $table->string('email', 100)->nullable();
            $table->string('telepon', 20)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('students');
    }
};
