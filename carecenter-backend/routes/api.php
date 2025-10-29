<?php
use App\Http\Controllers\RegistroController;

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    // Usuarios y roles
    UsuarioController,
    PacienteController,
    NutricionistaController,
    RepartidorController,
    AdministradorController,

    // Apoyo
    DireccionController,

    // Nutrición y planificación
    AlimentoController,
    RecetaController,
    RecetaAlimentoController,
    PlanController,
    PlanDetalleController,

    // Suscripción y medición
    SuscripcionController,
    MedicionController,

    // Entregas y excepciones
    CalendarioEntregaController,
    ExcepcionEntregaController,
    EntregaController,
    EntregaRepartidorController,

    // Finanzas
    PagoController,
    FacturaController,
    DetalleFacturaController
};

// ====================================================================
// API PRINCIPAL - CARECENTER 2.0
// ====================================================================

// 🌐 Endpoint de prueba (opcional)
Route::get('/', function () {
    return response()->json(['message' => 'API CareCenter 2.0 funcionando correctamente']);
});


Route::post('login', [AuthController::class, 'login']);

Route::post('registro/paciente', [RegistroController::class, 'registrarPaciente']);

// ====================================================================
// 👥 USUARIOS Y ROLES
// ====================================================================
Route::apiResource('usuarios', UsuarioController::class);
Route::apiResource('pacientes', PacienteController::class);
Route::apiResource('nutricionistas', NutricionistaController::class);
Route::apiResource('repartidores', RepartidorController::class);
Route::apiResource('administradores', AdministradorController::class);

// ====================================================================
// 📍 DIRECCIONES
// ====================================================================
Route::apiResource('direcciones', DireccionController::class);

// ====================================================================
// 🍱 NUTRICIÓN Y PLANIFICACIÓN
// ====================================================================
Route::apiResource('alimentos', AlimentoController::class);
Route::apiResource('recetas', RecetaController::class);
Route::apiResource('receta-alimentos', RecetaAlimentoController::class);
Route::apiResource('planes', PlanController::class);
Route::apiResource('plan-detalles', PlanDetalleController::class);

// ====================================================================
// 📆 SUSCRIPCIONES Y MEDICIONES
// ====================================================================
Route::apiResource('suscripciones', SuscripcionController::class);
Route::apiResource('mediciones', MedicionController::class);

// ====================================================================
// 🚚 ENTREGAS Y EXCEPCIONES
// ====================================================================
Route::apiResource('calendario-entregas', CalendarioEntregaController::class);
Route::apiResource('excepcion-entregas', ExcepcionEntregaController::class);
Route::apiResource('entregas', EntregaController::class);
Route::apiResource('entrega-repartidores', EntregaRepartidorController::class);

// ====================================================================
// 💳 PAGOS Y FACTURACIÓN
// ====================================================================
Route::apiResource('pagos', PagoController::class);
Route::apiResource('facturas', FacturaController::class);

// ✅ Ruta explícita para insertar detalle de factura
Route::post('detalle-factura', [DetalleFacturaController::class, 'store']);
Route::get('detalle-factura', [DetalleFacturaController::class, 'index']);
Route::get('detalle-factura/{id}', [DetalleFacturaController::class, 'show']);

// ====================================================================
// 🧩 OPCIONAL: RUTA DE PRUEBA PARA VER TODAS LAS RUTAS ACTIVAS
// ====================================================================
// Route::get('/rutas', function() { return collect(Route::getRoutes())->map->uri; });



// ====================================================================
// 🔗 RUTAS PERSONALIZADAS PARA NUTRICIONISTA Y PACIENTE
// ====================================================================

// 1️⃣ Nutricionista asigna un plan a un paciente
Route::post('nutricionista/asignar-plan', [NutricionistaController::class, 'asignarPlan']);

// 2️⃣ Paciente obtiene su menú del día según plan activo
Route::get('paciente/menu-hoy/{id_usuario}', [PacienteController::class, 'menuHoy']);

// 3️⃣ (Opcional) Obtener los pacientes de un nutricionista
Route::get('nutricionista/{id}/pacientes', [NutricionistaController::class, 'listarPacientes']);



