<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Repartidor extends Model
{
    protected $table = 'repartidor';
    protected $primaryKey = 'id_repartidor';
    public $timestamps = true;
    protected $fillable = ['id_usuario', 'nombre', 'apellido', 'telefono', 'placa_vehiculo'];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }
    public function entregas()
    {
        return $this->hasMany(Entrega::class, 'id_repartidor');
    }
}
