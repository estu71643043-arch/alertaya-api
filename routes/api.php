<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Usuarios\UsuariosController;
use App\Http\Controllers\Reportes\ReportesController;
use App\Http\Controllers\Ubicaciones\UbicacionesController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\detalle\DetalleReportesController;

//RUTAS DE USUARIOS
Route::prefix('usuarios')->group(function () {
    Route::get('/', [UsuariosController::class, 'index']);        // Listar todos los usuarios
    Route::post('/', [UsuariosController::class, 'store']);       // Registrar nuevo usuario
    Route::delete('/{id}', [UsuariosController::class, 'destroy']); // Eliminar usuario
});

//RUTAS DE REPORTES
Route::prefix('reportes')->group(function () {
    Route::get('/', [ReportesController::class, 'index']);         // Listar todos los reportes
    Route::get('/usuario/{id}', [ReportesController::class, 'byUser']); // Listar reportes por usuario
    Route::get('/tipo/{tipo}', [ReportesController::class, 'byTipo']);  // Listar reportes por tipo
    Route::post('/', [ReportesController::class, 'store']);        // Registrar nuevo reporte
    Route::get('/{id}', [ReportesController::class, 'show']);      // Mostrar reporte específico
    Route::patch('/{id}', [ReportesController::class, 'updateEstadoPrioridad']); // Actualizar estado/prioridad
    Route::delete('/{id}', [ReportesController::class, 'destroy']); // Eliminar reporte
});

//RUTAS DE UBICACIONES
Route::prefix('ubicaciones')->group(function () {
    Route::post('/', [UbicacionesController::class, 'store']); // Registrar nueva ubicación del usuario
});

//RUTAS DE ADMIN
Route::prefix('admin')->group(function () {
    Route::post('/login', [AdminController::class, 'login']); // Login del administrador
});

//RUTAS DE DETALLES DEL REPORTE
Route::prefix('detalles')->group(function () {
    Route::get('/', [DetalleReportesController::class, 'all']);      // Listar todos los detalles
    Route::post('/{rep_id}', [DetalleReportesController::class, 'store']);     // Crear
    Route::patch('/{rep_id}', [DetalleReportesController::class, 'update']);   // Actualizar
    Route::delete('/{rep_id}', [DetalleReportesController::class, 'destroy']); // Eliminar
});
