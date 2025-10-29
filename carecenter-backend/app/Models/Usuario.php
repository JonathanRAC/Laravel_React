<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuario';
    protected $primaryKey = 'id_usuario';
    public $timestamps = true;

    protected $fillable = ['username', 'email', 'password_hash', 'rol', 'estado'];

    public function paciente()
    {
        return $this->hasOne(Paciente::class, 'id_usuario');
    }
    public function nutricionista()
    {
        return $this->hasOne(Nutricionista::class, 'id_usuario');
    }
    public function repartidor()
    {
        return $this->hasOne(Repartidor::class, 'id_usuario');
    }
    public function administrador()
    {
        return $this->hasOne(Administrador::class, 'id_usuario');
    }
}
