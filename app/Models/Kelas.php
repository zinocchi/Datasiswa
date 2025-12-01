<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kelas extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas',
        'wali_kelas',
        'ruang_kelas'
    ];

    protected $dates = ['deleted_at'];

    /**
     * Relationship ke model Student
     */
    public function siswa(): HasMany
    {
        return $this->hasMany(Student::class, 'kelas_id');
    }
}


