<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'nim',
        'kontak',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function isMahasiswa(): bool
    {
        return $this->role === 'mahasiswa';
    }

    public function isIrt(): bool
    {
        return $this->role === 'irt';
    }
}
