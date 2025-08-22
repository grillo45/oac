<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;

// Importaciones de componentes Livewire
use App\Livewire\RegistrarPersonas;
use App\Livewire\GestionarPersonas;
use App\Livewire\RegistrarBeneficios;
use App\Livewire\AsignarBeneficios;
use App\Livewire\EditPersona;
use App\Livewire\DetallePersona;
use App\Livewire\MostrarHistorico;
use App\Livewire\ActaEntrega;
use App\Livewire\BeneficioPersona;
use App\Livewire\ConsultaGeneral;
use App\Livewire\ConsultaBeneficio;
use App\Livewire\ConsultaPersona;
use App\Livewire\GestionMemos;
use App\Livewire\GestionOficios;
use App\Livewire\GestionNotasEntrega;
use App\Livewire\GestionarNotasRetiro;
use App\Livewire\GestionarInventarioBeneficios;
use App\Livewire\MostrarMovimientosStock; // Importación necesaria para el reporte de stock

// Importación de controladores
use App\Http\Controllers\ReporteController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Aquí es donde puedes registrar las rutas web para tu aplicación. Estas
| rutas son cargadas por el RouteServiceProvider dentro de un grupo que
| contiene el middleware "web". ¡Ahora crea algo grandioso!
|
*/

// Ruta de la página de inicio (puede ser tu landing page o la página de login/dashboard)
Route::get('/', function () {
    return view('home');
});

// Rutas de autenticación de Laravel (login, registro, etc.)
Auth::routes();

// Rutas para la gestión de personas
Route::get('/personas/index', GestionarPersonas::class)->name('personas.index');
Route::get('/personas/create', RegistrarPersonas::class)->name('personas.create');
Route::get('/personas/edit/{id}', EditPersona::class)->name('personas.edit');
Route::get('/personas/detail/{id}', DetallePersona::class)->name('personas.detail');

// Ruta para la gestión de beneficios (definición de beneficios)
Route::get('/beneficios', RegistrarBeneficios::class)->name('beneficios.create');

// Ruta para la asignación de beneficios a personas
Route::get('asignar/beneficios', AsignarBeneficios::class)->name('beneficios.assignment');

// Ruta para el histórico de entregas
Route::get('historico/index', MostrarHistorico::class)->name('historico.index');

// Ruta para ver beneficios por persona (si aplica)
Route::get('beneficio/persona/{id}', BeneficioPersona::class)->name('beneficios.persona');

// Enrutamiento de las consultas
Route::get('consulta/general', ConsultaGeneral::class)->name('consulta.general');
Route::get('consulta/beneficio', ConsultaBeneficio::class)->name('consulta.beneficio');
Route::get('consultas/persona', ConsultaPersona::class)->name('consultas.persona');
// Ruta para el reporte de movimientos de stock
Route::get('/reportes/movimientos-stock', MostrarMovimientosStock::class)->name('reportes.movimientos_stock');


// Enrutamiento de los reportes (PDFs)
Route::get('acta/pdf/{id}', [ReporteController::class, 'acta'])->name('reporte.acta');
Route::get('reporte/general/fechaIni/{f1}/fechaFin/{f2}', [ReporteController::class, 'reporteGeneral'])->name('reporte.general');
Route::get('reporte/beneficio/{id}/fechaIni/{f1}/fechaFin/{f2}', [ReporteController::class, 'reporteBeneficio'])->name('reporte.beneficio');
// Ruta para el reporte PDF de movimientos de stock
Route::get('/reportes/movimientos-stock/pdf', [ReporteController::class, 'reporteMovimientosStockPdf'])->name('reporte.movimientos_stock_pdf');
// Ruta para el reporte PDF de entregas por persona
Route::get('/reportes/entregas-persona/pdf', [ReporteController::class, 'reporteEntregasPorPersonaPdf'])->name('reporte.entregas_persona_pdf');


// Esta es la ruta para el PDF de Nota de Retiro
Route::get('documentos/nota-retiro/{id}', [ReporteController::class, 'notaRetiroPdf'])->name('documentos.nota_retiro_pdf');


// Rutas para el módulo de comunicaciones internas
Route::get('/memos', GestionMemos::class)->name('memos.index');
Route::get('/oficios', GestionOficios::class)->name('oficios.index');
Route::get('/notas-entrega', GestionNotasEntrega::class)->name('notas_entrega.index');
Route::get('/notas-retiro', GestionarNotasRetiro::class)->name('notas_retiro.index');

// Ruta para la gestión de inventario de beneficios
Route::get('/inventario/beneficios', GestionarInventarioBeneficios::class)->name('inventario.beneficios');