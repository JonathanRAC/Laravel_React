<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalendarioEntrega extends Model
{
    protected $table = 'calendario_entrega';
    protected $primaryKey = 'id_calendario_entrega';
    public $timestamps = true;

    protected $fillable = [
        'id_suscripcion',
        'fecha',
        'hora_inicio',
        'hora_fin',
        'estado'
    ];

    public function suscripcion()
    {
        return $this->belongsTo(Suscripcion::class, 'id_suscripcion');
    }

    public function entrega()
    {
        return $this->hasOne(Entrega::class, 'id_calendario_entrega');
    }
}
