<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemilik extends Model
{
    protected $table = 'pemilik';
    protected $primarykey = 'idpemilik';
    protected $fillable = ['no_wa','alamat'];

    public function user()
    {
        return $this->belongsTo(User::class, 'iduser', 'iduser');
    }
}