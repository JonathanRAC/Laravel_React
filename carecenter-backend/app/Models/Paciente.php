<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    protected $table = 'paciente';
    protected $primaryKey = 'id_paciente';
    public $timestamps = true;
    protected $fillable = ['id_usuario', 'nombre', 'apellido', 'telefono', 'fecha_nac', 'genero', 'id_direccion'];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }
    public function direccion()
    {
        return $this->belongsTo(Direccion::class, 'id_direccion');
    }
    public function suscripciones()
    {
        return $this->hasMany(Suscripcion::class, 'id_paciente');
    }
    public function mediciones()
    {
        return $this->hasMany(Medicion::class, 'id_paciente');
    }
    public function entregas()
    {
        return $this->hasMany(Entrega::class, 'id_paciente');
    }
}
