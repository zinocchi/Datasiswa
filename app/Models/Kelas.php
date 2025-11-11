<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kelas extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nama_kelas',
        'wali_kelas',
        'ruang_kelas'
    ];

    public function students()
    {
        return $this->hasMany(Student::class, 'kelas_id');
    }
}
