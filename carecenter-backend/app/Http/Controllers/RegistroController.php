<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Usuario;
use App\Models\Paciente;

class RegistroController extends Controller
{
    public function registrarPaciente(Request $r)
    {
        $r->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'email' => 'required|email|unique:usuario',
            'password' => 'required|string|min:4',
            'telefono' => 'nullable|string|max:30',
            'fecha_nac' => 'nullable|date',
            'genero' => 'nullable|in:M,F,X',
            'id_direccion' => 'nullable|integer'
        ]);

        try {
            DB::beginTransaction();

            // Crear usuario base
            $usuario = Usuario::create([
                'username' => strtolower($r->nombre . '.' . $r->apellido),
                'email' => $r->email,
                'password_hash' => $r->password,
                'rol' => 'paciente',
                'estado' => 'activo'
            ]);

            // Crear paciente asociado
            $paciente = Paciente::create([
                'id_usuario' => $usuario->id_usuario,
                'nombre' => $r->nombre,
                'apellido' => $r->apellido,
                'telefono' => $r->telefono,
                'fecha_nac' => $r->fecha_nac,
                'genero' => $r->genero,
                'id_direccion' => $r->id_direccion
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Paciente registrado correctamente',
                'usuario' => $usuario,
                'paciente' => $paciente
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'Error al registrar paciente',
                'detalle' => $e->getMessage()
            ], 500);
        }
    }
}
