<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExcepcionEntrega extends Model
{
    protected $table = 'excepcion_entrega';
    protected $primaryKey = 'id_excepcion';
    public $timestamps = true;

    protected $fillable = [
        'id_suscripcion',
        'fecha',
        'motivo',
        'accion',
        'id_direccion_nueva',
        'comentario'
    ];

    public function suscripcion()
    {
        return $this->belongsTo(Suscripcion::class, 'id_suscripcion');
    }

    public function direccionNueva()
    {
        return $this->belongsTo(Direccion::class, 'id_direccion_nueva');
    }
}
