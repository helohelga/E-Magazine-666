<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Komentar extends Model
{
    protected $table = 'komentar';
    protected $primaryKey = 'id_komentar';
    
    protected $fillable = [
        'id_artikel',
        'id_user', 
        'isi_komentar',
        'tanggal'
    ];
    
    protected $casts = [
        'tanggal' => 'datetime',
        'created_at' => 'datetime'
    ];
    
    public $timestamps = false;
    
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
    
    public function article()
    {
        return $this->belongsTo(Article::class, 'id_artikel', 'id_artikel');
    }
}