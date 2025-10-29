<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Factura extends Model
{
    protected $table = 'factura';
    protected $primaryKey = 'id_factura';
    public $timestamps = true;

    protected $fillable = [
        'id_paciente',
        'id_suscripcion',
        'fecha_emision',
        'total',
        'metodo_pago',
        'estado',
        'observacion'
    ];

    // 🔹 Relaciones
    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'id_paciente');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleFactura::class, 'id_factura');
    }
}
