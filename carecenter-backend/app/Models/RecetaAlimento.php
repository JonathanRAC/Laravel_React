<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecetaAlimento extends Model
{
    protected $table = 'receta_alimento';
    public $timestamps = false;

    protected $fillable = [
        'id_receta',
        'id_alimento',
        'cantidad',
        'unidad'
    ];

    public function receta()
    {
        return $this->belongsTo(Receta::class, 'id_receta');
    }

    public function alimento()
    {
        return $this->belongsTo(Alimento::class, 'id_alimento');
    }
}
