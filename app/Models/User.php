<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $primaryKey = 'id_user';
    protected $guard_name = 'web';

    protected $fillable = [
        'username',
        'password',
        'must_change_password',
        'role_legacy',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'must_change_password' => 'boolean',
        ];
    }
    public function mahasiswa(){
        return $this->hasOne(Mahasiswa::class, 'id_user', 'id_user');
    }
    public function getDefaultGuardName(): string { return 'web'; }
    public function aktifKaprodi(): bool {
        return $this->hasRole('kaprodi') && $this->dosen &&
            \App\Models\RiwayatJabatan::aktif()
                ->where('jabatan','kaprodi')->where('id_dosen',$this->dosen->id_dosen)->exists();
    }

    public function dosen(){
        return $this->hasOne(Dosen::class, 'id_user', 'id_user'); 
    }
}
