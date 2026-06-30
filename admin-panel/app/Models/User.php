<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'user';
    protected $primaryKey = 'id_user';
    public $timestamps = false;
    protected $guarded = [];
    protected $fillable = [
        'username',
        'password',
        'NIK',
        'id_pegawai',
        'id_level',
        'id_unit',
        'login_online',
        'ket',
        'id_komponen',
    ];
    protected $hidden = ['password'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'login_online' => 'integer',
        ];
    }

    public function getNameAttribute(): string
    {
        return (string) ($this->attributes['username'] ?? '');
    }
}
