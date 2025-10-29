<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receta extends Model
{
    protected $table = 'receta';
    protected $primaryKey = 'id_receta';
    public $timestamps = true;

    protected $fillable = [
        'nombre',
        'descripcion',
        'imagen', // ✅
        'kcal_total',
        'activo'
    ];

    protected $casts = [
        'kcal_total' => 'float',
        'activo' => 'boolean',
    ];

    // 🔹 Relación muchos a muchos con alimentos (pivot: receta_alimento)
    public function alimentos()
    {
        return $this->belongsToMany(Alimento::class, 'receta_alimento', 'id_receta', 'id_alimento')
            ->withPivot(['cantidad', 'unidad']);
    }

    // 🔹 Una receta puede formar parte de muchos planes (a través de plan_detalle)
    public function planDetalles()
    {
        return $this->hasMany(PlanDetalle::class, 'id_receta', 'id_receta');
    }
}
