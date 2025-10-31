<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $table = 'users'; // jika admin disimpan di tabel yang sama

    protected $fillable = [
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Laravel secara default pakai "password"
    // tapi kita ubah agar sesuai kolom "PASSWORD"
    public function getAuthPassword()
    {
        return $this->password;
    }
}
