<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jenishewan extends Mode
{
    protected $table = 'jenis_hewan';
    protected $primarykey = 'idjenis_hewan';
    protected $fillable = ['nama_jenis_hewan'];
}
