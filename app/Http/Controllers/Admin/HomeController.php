<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Carbon\Carbon; // Importar Carbon para manejar fechas
use Illuminate\Support\Facades\DB; // ¡IMPORTANTE! Importar DB para consultas raw o agrupadas

// Importar los modelos necesarios
use App\Models\Beneficio;
use App\Models\Persona;
use App\Models\Entrega;
use App\Models\AsignacionBeneficioItem; // ¡IMPORTANTE! Importar el nuevo modelo de ítems

class HomeController extends Controller
{
    /**
     * Constructor para aplicar middleware de autenticación.
     * Asegura que solo usuarios autenticados puedan acceder al dashboard.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Muestra el dashboard principal con las métricas solicitadas.
     */
    public function index(): View
    {
        // 1. Inventario en stock por tipo específico
        // Suma la columna 'stock' para cada tipo de beneficio.
        $totalAlimentoStock = Beneficio::where('tipo_beneficio', 'ALIMENTO')->sum('stock');
        $totalPolloStock = Beneficio::where('tipo_beneficio', 'POLLO')->sum('stock');
        $totalMortadelaStock = Beneficio::where('tipo_beneficio', 'MORTADELA')->sum('stock');
        // Puedes añadir más líneas aquí si tienes otros tipos de inventario que quieras destacar.

        // 2. Cantidad de Personas Atendidas en el mes actual
        // Define el inicio y fin del mes actual.
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        // Cuenta las personas únicas que han recibido beneficios dentro del mes actual.
        // La tabla 'entregas' ahora solo registra la asignación principal.
        $personasAtendidasMes = Entrega::whereBetween('fecha_entrega', [$startOfMonth, $endOfMonth])
                                       ->distinct('persona_id') // Cuenta solo IDs de persona únicos.
                                       ->count('persona_id');

        // 3. Cantidad de Beneficios Entregados por tipo (en total, no solo en el mes)
        // ¡MODIFICADO! Ahora usamos la tabla intermedia 'asignacion_beneficio_items'
        // para obtener los detalles de los beneficios entregados.
        $beneficiosEntregadosPorTipo = DB::table('asignacion_beneficio_items')
                                            ->join('beneficios', 'asignacion_beneficio_items.beneficio_id', '=', 'beneficios.id')
                                            ->select('beneficios.tipo_beneficio', DB::raw('SUM(asignacion_beneficio_items.cantidad) as total_entregados')) // Sumamos las cantidades de los ítems
                                            ->groupBy('beneficios.tipo_beneficio')
                                            ->pluck('total_entregados', 'tipo_beneficio')
                                            ->toArray();

        // Asignar los conteos a variables individuales para facilitar el acceso en la vista.
        // Usa el operador null coalescing (?? 0) para asegurar que la variable sea 0 si no hay entregas para ese tipo.
        // Asegúrate de que los nombres de los tipos ('ALIMENTO', 'POLLO', etc.) coincidan exactamente
        // con los valores que tienes en la columna 'tipo_beneficio' de tu tabla 'beneficios'.
        $alimentoEntregado = $beneficiosEntregadosPorTipo['ALIMENTO'] ?? 0;
        $polloEntregado = $beneficiosEntregadosPorTipo['POLLO'] ?? 0; // Asumo que "POLLO" es un tipo_beneficio directo
        $mortadelaEntregado = $beneficiosEntregadosPorTipo['MORTADELA'] ?? 0; // Asumo que "MORTADELA" es un tipo_beneficio directo
        $medicamentosEntregado = $beneficiosEntregadosPorTipo['MEDICAMENTOS'] ?? 0;
        $insumoMedicoEntregado = $beneficiosEntregadosPorTipo['INSUMO MEDICO'] ?? 0;
        $equiposMedicoEntregado = $beneficiosEntregadosPorTipo['EQUIPOS MEDICO'] ?? 0;

        // 4. Cantidad de personas registradas en el sistema (total)
        $totalPersonasRegistradas = Persona::count();

        // Pasar todos los datos calculados a la vista 'admin.index'.
        return view('admin.index', compact(
            'totalAlimentoStock',
            'totalPolloStock',
            'totalMortadelaStock',
            'personasAtendidasMes',
            'alimentoEntregado',
            'polloEntregado',
            'mortadelaEntregado',
            'medicamentosEntregado',
            'insumoMedicoEntregado',
            'equiposMedicoEntregado',
            'totalPersonasRegistradas'
        ));
    }
}