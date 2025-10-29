<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Suscripcion extends Model
{
    protected $table = 'suscripcion';
    protected $primaryKey = 'id_suscripcion';
    public $timestamps = true;

    protected $fillable = [
        'id_paciente',
        'id_plan',
        'fecha_inicio',
        'fecha_fin',
        'estado',
        'id_direccion_entrega',
        'notas'
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'id_paciente');
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class, 'id_plan');
    }

    public function direccion()
    {
        return $this->belongsTo(Direccion::class, 'id_direccion_entrega');
    }

    public function entregas()
    {
        return $this->hasMany(Entrega::class, 'id_suscripcion');
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class, 'id_suscripcion');
    }

    public function calendario()
    {
        return $this->hasMany(CalendarioEntrega::class, 'id_suscripcion');
    }
}
