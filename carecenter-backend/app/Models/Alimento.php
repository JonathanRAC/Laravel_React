<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alimento extends Model
{
    protected $table = 'alimento';
    protected $primaryKey = 'id_alimento';
    public $timestamps = true;

    protected $fillable = [
        'nombre',
        'unidad_base',
        'kcal_x_unidad',
        'activo'
    ];

    protected $casts = [
        'kcal_x_unidad' => 'float',
        'activo' => 'boolean',
    ];

    /**
     * 🔹 Relación muchos a muchos con Receta.
     * Un alimento puede estar en muchas recetas,
     * y cada receta define la cantidad y unidad de este alimento.
     */
    public function recetas()
    {
        return $this->belongsToMany(Receta::class, 'receta_alimento', 'id_alimento', 'id_receta')
            ->withPivot(['cantidad', 'unidad'])
            ->withTimestamps();
    }
}
