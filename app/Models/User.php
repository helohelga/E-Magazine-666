<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'users';
    protected $primaryKey = 'id_user';
    public $timestamps = false;
    
    protected $fillable = [
        'nama',
        'username', 
        'password',
        'role'
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];
    
    // For compatibility with existing code
    public function getNameAttribute()
    {
        return $this->nama;
    }
    
    public function getEmailAttribute()
    {
        return $this->username . '@emagazine.com';
    }
    
    public function getIdAttribute()
    {
        return $this->id_user;
    }
}