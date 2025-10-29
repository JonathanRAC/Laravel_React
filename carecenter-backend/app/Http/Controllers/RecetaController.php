<?php
namespace App\Http\Controllers;

use App\Models\Receta;
use App\Models\RecetaAlimento;
use Illuminate\Http\Request;

class RecetaController extends Controller
{
    // ============================================
    // 🔹 LISTAR TODAS LAS RECETAS ACTIVAS
    // ============================================
    public function index()
    {
        $recetas = Receta::with('alimentos')
            ->where('activo', 1)
            ->orderBy('nombre')
            ->get();

        return response()->json($recetas);
    }

    // ============================================
    // 🔹 CREAR NUEVA RECETA (con imagen Base64 o URL)
    // ============================================
    public function store(Request $r)
    {
        $r->validate([
            'nombre' => 'required|string|max:150|unique:receta',
            'descripcion' => 'nullable|string',
            'kcal_total' => 'nullable|numeric|min:0',
            'imagen' => 'nullable|string', // ✅ base64 o URL
            'alimentos' => 'nullable|array'
        ]);

        // Crear receta base
        $receta = Receta::create([
            'nombre' => $r->nombre,
            'descripcion' => $r->descripcion,
            'kcal_total' => $r->kcal_total ?? 0,
            'activo' => 1,
            'imagen' => $r->imagen ?? null // ✅ guardar imagen
        ]);

        // Si envían alimentos, los guardamos en la tabla pivote
        if ($r->has('alimentos')) {
            foreach ($r->alimentos as $item) {
                RecetaAlimento::create([
                    'id_receta' => $receta->id_receta,
                    'id_alimento' => $item['id_alimento'],
                    'cantidad' => $item['cantidad'],
                    'unidad' => $item['unidad']
                ]);
            }
        }

        return response()->json([
            'message' => '✅ Receta creada exitosamente',
            'receta' => $receta->load('alimentos')
        ], 201);
    }

    // ============================================
    // 🔹 MOSTRAR UNA RECETA CON SUS ALIMENTOS
    // ============================================
    public function show($id)
    {
        $receta = Receta::with('alimentos')->findOrFail($id);
        return response()->json($receta);
    }

    // ============================================
    // 🔹 ACTUALIZAR RECETA (nombre, descripción, kcal, imagen)
    // ============================================
    public function update(Request $r, $id)
    {
        $receta = Receta::findOrFail($id);

        $r->validate([
            'nombre' => 'sometimes|string|max:150|unique:receta,nombre,' . $id . ',id_receta',
            'descripcion' => 'nullable|string',
            'kcal_total' => 'nullable|numeric|min:0',
            'imagen' => 'nullable|string'
        ]);

        $receta->update($r->only(['nombre', 'descripcion', 'kcal_total', 'imagen']));

        return response()->json([
            'message' => '♻️ Receta actualizada correctamente',
            'receta' => $receta->load('alimentos')
        ]);
    }

    // ============================================
    // 🔹 DESACTIVAR (NO ELIMINAR) RECETA
    // ============================================
    public function destroy($id)
    {
        $receta = Receta::findOrFail($id);
        $receta->activo = 0;
        $receta->save();

        return response()->json(['message' => '🗑️ Receta desactivada correctamente']);
    }
}
