<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Nutricionista extends Model
{
    protected $table = 'nutricionista';
    protected $primaryKey = 'id_nutricionista';
    public $timestamps = true;
    protected $fillable = ['id_usuario', 'nombre', 'apellido', 'matricula', 'especialidad', 'telefono'];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }
    public function planes()
    {
        return $this->hasMany(Plan::class, 'creado_por');
    }
}
