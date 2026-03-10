<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class foto extends Model
{
    protected $table = 'foto';
    public $timestamps = false;
    protected $fillable = ['JudulFoto', 'DeskripsiFoto', 'TanggalUnggah', 'LokasiFile', 'AlbumID', 'UserID'];

    public function user()
    {
        return $this->belongsTo(User::class, 'UserID', 'id');
    }

    public function album()
    {
        return $this->belongsTo(Album::class, 'AlbumID', 'id');
    }

    public function comments()
    {
        return $this->hasMany(komentarfoto::class, 'FotoID', 'id');
    }

    public function likes()
    {
        return $this->hasMany(likefoto::class, 'FotoID', 'id');
    }
}
