<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $table = 'artikel';
    protected $primaryKey = 'id_artikel';
    
    protected $fillable = [
        'judul',
        'isi',
        'tanggal',
        'id_user',
        'id_kategori',
        'foto',
        'status'
    ];

    protected $casts = [
        'tanggal' => 'date'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function comments()
    {
        return $this->hasMany(Komentar::class, 'id_artikel', 'id_artikel');
    }

    public function isLikedBy($userId)
    {
        return \DB::table('like')->where('id_artikel', $this->id_artikel)->where('id_user', $userId)->exists();
    }

    public function likesCount()
    {
        return \DB::table('like')->where('id_artikel', $this->id_artikel)->count();
    }
}
