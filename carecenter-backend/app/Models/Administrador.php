<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Administrador extends Model
{
    protected $table = 'administrador';
    protected $primaryKey = 'id_administrador';
    public $timestamps = true;
    protected $fillable = ['id_usuario', 'nombre', 'apellido', 'telefono'];
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }
}
