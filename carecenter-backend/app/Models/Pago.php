<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    protected $table = 'pago';
    protected $primaryKey = 'id_pago';
    public $timestamps = true;

    protected $fillable = [
        'id_suscripcion',
        'monto',
        'metodo',
        'fecha_pago',
        'estado',
        'comprobante'
    ];

    public function suscripcion()
    {
        return $this->belongsTo(Suscripcion::class, 'id_suscripcion');
    }
}
