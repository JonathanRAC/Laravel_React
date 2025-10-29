<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entrega extends Model
{
    protected $table = 'entrega';
    protected $primaryKey = 'id_entrega';
    public $timestamps = true;

    protected $fillable = [
        'id_calendario_entrega',
        'id_suscripcion',
        'id_paciente',
        'id_repartidor',
        'id_direccion',
        'fecha',
        'hora',
        'estado',
        'comentario',
        'evidencia_url'
    ];

    public function calendario()
    {
        return $this->belongsTo(CalendarioEntrega::class, 'id_calendario_entrega');
    }

    public function suscripcion()
    {
        return $this->belongsTo(Suscripcion::class, 'id_suscripcion');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'id_paciente');
    }

    public function repartidor()
    {
        return $this->belongsTo(Repartidor::class, 'id_repartidor');
    }

    public function direccion()
    {
        return $this->belongsTo(Direccion::class, 'id_direccion');
    }
}
