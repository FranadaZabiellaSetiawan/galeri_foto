<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class komentarfoto extends Model
{
    protected $table = 'komentarfoto';
    public $timestamps = false;
    protected $fillable = ['FotoID', 'UserID', 'IsiKomentar', 'TanggalKomentar'];

    public function user()
    {
        return $this->belongsTo(User::class, 'UserID', 'id');
    }

    public function foto()
    {
        return $this->belongsTo(Foto::class, 'FotoID', 'id');
    }
}