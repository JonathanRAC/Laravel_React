<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EntregaRepartidor extends Model
{
    protected $table = 'entrega_repartidor';
    protected $primaryKey = 'id_entrega_repartidor';
    public $timestamps = false;

    protected $fillable = [
        'id_entrega',
        'id_repartidor',
        'estado_asignacion'
    ];

    public function entrega()
    {
        return $this->belongsTo(Entrega::class, 'id_entrega');
    }

    public function repartidor()
    {
        return $this->belongsTo(Repartidor::class, 'id_repartidor');
    }
}
