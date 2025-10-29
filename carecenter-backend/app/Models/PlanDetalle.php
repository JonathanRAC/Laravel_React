<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanDetalle extends Model
{
    protected $table = 'plan_detalle';
    protected $primaryKey = 'id_plan_detalle';
    public $timestamps = true;

    protected $fillable = [
        'id_plan',
        'dia',
        'tipo_comida',
        'id_receta',
        'notas'
    ];

    protected $casts = [
        'dia' => 'integer',
    ];

    // 🔹 Cada detalle pertenece a un plan
    public function plan()
    {
        return $this->belongsTo(Plan::class, 'id_plan', 'id_plan');
    }

    // 🔹 Cada detalle pertenece a una receta
    public function receta()
    {
        return $this->belongsTo(Receta::class, 'id_receta', 'id_receta');
    }
}
