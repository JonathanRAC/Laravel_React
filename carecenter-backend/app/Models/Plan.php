<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $table = 'plan';
    protected $primaryKey = 'id_plan';
    public $timestamps = true;

    protected $fillable = [
        'nombre',
        'tipo_dias',
        'objetivo',
        'kcal_diarias',
        'creado_por',
        'activo'
    ];

    protected $casts = [
        'kcal_diarias' => 'float',
        'activo' => 'boolean',
    ];

    // 🔹 Un plan es creado por un nutricionista
    public function nutricionista()
    {
        return $this->belongsTo(Nutricionista::class, 'creado_por', 'id_nutricionista');
    }

    // 🔹 Un plan tiene muchos detalles (uno por día/tipo de comida)
    public function detalles()
    {
        return $this->hasMany(PlanDetalle::class, 'id_plan', 'id_plan');
    }

    // 🔹 Un plan puede tener muchas suscripciones (pacientes)
    public function suscripciones()
    {
        return $this->hasMany(Suscripcion::class, 'id_plan', 'id_plan');
    }
}
