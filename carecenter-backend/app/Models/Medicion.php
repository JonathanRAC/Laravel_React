<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicion extends Model
{
    protected $table = 'medicion';
    protected $primaryKey = 'id_medicion';
    public $timestamps = true;

    protected $fillable = [
        'id_paciente',
        'fecha',
        'peso_kg',
        'altura_m',
        'grasa_pct',
        'observacion'
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'id_paciente');
    }
}
