<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class album extends Model
{
    protected $table = 'album';
    public $timestamps = false;
    protected $fillable = ['NamaAlbum', 'Deskripsi', 'TanggalDibuat', 'UserID'];
    public function user()
    {
        return $this->belongsTo(User::class, 'UserID', 'id');
    }
}
