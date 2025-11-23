<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Like extends Model
{
    protected $table = 'like';
    protected $primaryKey = 'id_like';
    public $timestamps = false;
    
    protected $fillable = ['id_artikel', 'id_user', 'tanggal'];

    public function article()
    {
        return $this->belongsTo(Article::class, 'id_artikel', 'id_artikel');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}