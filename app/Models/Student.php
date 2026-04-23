<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['nama', 'kelas', 'jurusan', 'tanggal_lahir', 'jenis_kelamin', 'alamat'];
}
