<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use NumberFormatter;
use Illuminate\Support\Facades\Auth; // Importar Auth para obtener el usuario
use Illuminate\Support\Facades\File; // Importar File para leer el archivo de imagen

use App\Models\Entrega;
use App\Models\Persona;
use App\Models\Beneficio;
use App\Models\Estado;
use App\Models\Municipio;
use App\Models\Parroquia;
use App\Models\NotaRetiro;
use App\Models\AsignacionBeneficioItem;
use App\Models\StockMovement;

use Dompdf\Options;

class ReporteController extends Controller
{
    public function notaRetiroPdf($id)
    {
        $nota = NotaRetiro::with(['persona', 'beneficio'])->findOrFail($id);
        Carbon::setLocale('es');

        // Cargar y convertir el logo a Base64
        $logoPath = public_path('img/logo_oac.jpg');
        $logoBase64 = null;
        if (File::exists($logoPath)) {
            $type = pathinfo($logoPath, PATHINFO_EXTENSION);
            $data = File::get($logoPath);
            $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        }

        $data = [
            'mes_anio_oac' => Carbon::parse($nota->fecha_emision)->translatedFormat('m-Y'),
            'fecha_caracas' => 'Caracas, ' . Carbon::parse($nota->fecha_emision)->translatedFormat('d \d\e F \d\e Y'),
            'dia_letra_parentesis' => $this->convertirNumeroALetras($nota->fecha_emision->day),
            'mes_letra' => Carbon::parse($nota->fecha_emision)->translatedFormat('F'),
            'anio_numero' => Carbon::parse($nota->fecha_emision)->translatedFormat('Y'),
            'observaciones' => $nota->contenido,
            'cantidad_letras' => $this->convertirNumeroALetras($nota->cantidad_entregada),
            'cantidad_numeros' => $nota->cantidad_entregada,
            'beneficio_nombre' => $nota->beneficio->descripcion,

            'persona_recibe' => [
                'nombre' => $nota->persona->primer_nombre . ' ' . $nota->persona->primer_apellido,
                'cedula' => $nota->persona->cedula,
            ],
            'persona_entrega' => [
                'nombre' => $nota->firmante,
                'cargo' => 'DIRECTOR(A) DE OAC',
            ],
            'logoBase64' => $logoBase64, // Pasar el logo Base64
            'userName' => Auth::check() ? Auth::user()->name : 'N/A', // Pasar el nombre de usuario
        ];

        $pdf = Pdf::loadView('documentos.reporte_nota_retiro', $data);
        return $pdf->stream('nota_retiro_' . $nota->id . '.pdf');
    }

    private function convertirNumeroALetras($numero)
    {
        $formatter = new NumberFormatter('es', NumberFormatter::SPELLOUT);
        return strtoupper($formatter->format($numero));
    }

    public function acta($id_entrega)
    {
        $entrega = Entrega::with(['persona', 'items.beneficio'])->findOrFail($id_entrega);

        Carbon::setLocale('es');
        $meses = array("01"  => "Enero",   "02" =>"Febrero",     "03" =>"Marzo",
                       "04"  =>"Abril",    "05" =>"Mayo",         "06" =>"Junio",
                       "07"  =>"Julio",    "08" => "Agosto",      "09" => "Septiembre",
                       "10" => "Octubre",  "11" => "Noviembre",  "12" =>"Diciembre");
        
        $fecha_actual_mes_num = Carbon::now()->format('m');
        $mes_actual_letras = $meses[$fecha_actual_mes_num];

        // Cargar y convertir el logo a Base64
        $logoPath = public_path('img/logo_oac.jpg');
        $logoBase64 = null;
        if (File::exists($logoPath)) {
            $type = pathinfo($logoPath, PATHINFO_EXTENSION);
            $data = File::get($logoPath);
            $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        }

        $data = [
            'mes' => $mes_actual_letras,
            'persona' => $entrega->persona,
            'entrega' => $entrega,
            'entregas_items' => $entrega->items,
            'fecha_entrega_formateada' => $entrega->fecha_entrega->format('d-m-Y'),
            'estadoPersona' => $entrega->persona->estado ? Estado::find($entrega->persona->estado) : null,
            'municipioPersona' => $entrega->persona->municipio ? Municipio::find($entrega->persona->municipio) : null,
            'parroquiaPersona' => $entrega->persona->parroquia ? Parroquia::find($entrega->persona->parroquia) : null,
            'logoBase64' => $logoBase64, // Pasar el logo Base64
            'userName' => Auth::check() ? Auth::user()->name : 'N/A', // Pasar el nombre de usuario
        ];

        $pdf = Pdf::loadView('reportes.acta', $data);
        return $pdf->stream('acta_entrega_' . $entrega->id . '.pdf');
    }

    public function reporteGeneral($f1, $f2){
        $entregas = Persona::select(
            'historicos.id',
            'personas.nacionalidad',
            'personas.cedula',
            'personas.primer_nombre',
            'personas.primer_apellido',
            'beneficios.descripcion',
            'historicos.fecha_entrega',
            'historicos.beneficio_id',
            'beneficios.descripcion'
        )
        ->Join('historicos', 'historicos.persona_id', '=', 'personas.id')
        ->Join('beneficios', 'historicos.beneficio_id', '=', 'beneficios.id')
        ->whereBetween('historicos.fecha_entrega', [$f1 , $f2])
        ->orderBy('historicos.fecha_entrega')
        ->get();  
        
        $i = 0;

        // Cargar y convertir el logo a Base64
        $logoPath = public_path('img/logo_oac.jpg');
        $logoBase64 = null;
        if (File::exists($logoPath)) {
            $type = pathinfo($logoPath, PATHINFO_EXTENSION);
            $data = File::get($logoPath);
            $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        }

        $pdf = Pdf::loadView('reportes.reporte-general', [
            'i' => $i,
            'f1' => $f1,
            'f2' => $f2,
            'entregas'=>$entregas,
            'logoBase64' => $logoBase64, // Pasar el logo Base64
            'userName' => Auth::check() ? Auth::user()->name : 'N/A', // Pasar el nombre de usuario
        ]);
        return $pdf->stream();
    }

    public function reporteBeneficio($id, $f1, $f2){
        $beneficio = Beneficio::find($id);

        $entregas = Persona::select(
            'historicos.id',
            'personas.nacionalidad',
            'personas.cedula',
            'personas.primer_nombre',
            'personas.primer_apellido',
            'beneficios.descripcion',
            'historicos.fecha_entrega',
            'historicos.beneficio_id',
            'beneficios.descripcion'
        )
        ->Join('historicos', 'historicos.persona_id', '=', 'personas.id')
        ->Join('beneficios', 'historicos.beneficio_id', '=', 'beneficios.id')
        ->where('historicos.beneficio_id', $id)  
        ->whereBetween('historicos.fecha_entrega', [$f1 , $f2])
        ->orderBy('historicos.fecha_entrega')
        ->get();  
        
        $i = 0;

        // Cargar y convertir el logo a Base64
        $logoPath = public_path('img/logo_oac.jpg');
        $logoBase64 = null;
        if (File::exists($logoPath)) {
            $type = pathinfo($logoPath, PATHINFO_EXTENSION);
            $data = File::get($logoPath);
            $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        }

        $pdf = Pdf::loadView('reportes.reporte-beneficio', [
            'i' => $i,
            'beneficio' => $beneficio->descripcion,
            'f1' => $f1,
            'f2' => $f2,
            'entregas'=>$entregas,
            'logoBase64' => $logoBase64, // Pasar el logo Base64
            'userName' => Auth::check() ? Auth::user()->name : 'N/A', // Pasar el nombre de usuario
        ]);
        return $pdf->stream();
    }

    /**
     * Genera un reporte PDF de movimientos de stock con filtros.
     * @param Request $request Los parámetros de filtro (search, fechaInicio, fechaFin, selectedBeneficio, selectedTipoMovimiento).
     * @return \Illuminate\Http\Response
     */
    public function reporteMovimientosStockPdf(Request $request)
    {
        // Obtener los parámetros de filtro de la solicitud
        $search = $request->query('search');
        $fechaInicio = $request->query('fechaInicio');
        $fechaFin = $request->query('fechaFin');
        $selectedBeneficio = $request->query('selectedBeneficio');
        $selectedTipoMovimiento = $request->query('selectedTipoMovimiento');

        // Construir la consulta de movimientos de stock
        $movimientos = StockMovement::query()
            ->with(['beneficio', 'user']) // Carga las relaciones para mostrar descripción y usuario
            ->when($search, function ($query) use ($search) {
                $query->where('observaciones', 'like', '%' . $search . '%')
                      ->orWhere('tipo_movimiento', 'like', '%' . $search . '%')
                      ->orWhereHas('beneficio', function ($q) use ($search) {
                          $q->where('descripcion', 'like', '%' . $search . '%');
                      });
            })
            ->when($fechaInicio, function ($query) use ($fechaInicio) {
                $query->whereDate('created_at', '>=', $fechaInicio);
            })
            ->when($fechaFin, function ($query) use ($fechaFin) {
                $query->whereDate('created_at', '<=', $fechaFin);
            })
            ->when($selectedBeneficio, function ($query) use ($selectedBeneficio) {
                $query->where('beneficio_id', $selectedBeneficio);
            })
            ->when($selectedTipoMovimiento && $selectedTipoMovimiento != 'TODOS', function ($query) use ($selectedTipoMovimiento) {
                $query->where('tipo_movimiento', $selectedTipoMovimiento);
            })
            ->orderBy('created_at', 'desc')
            ->get(); // Usar get() en lugar de paginate() para el PDF completo

        // Cargar y convertir el logo a Base64
        $logoPath = public_path('img/logo_oac.jpg');
        $logoBase64 = null;
        if (File::exists($logoPath)) {
            $type = pathinfo($logoPath, PATHINFO_EXTENSION);
            $data = File::get($logoPath);
            $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        }

        // Preparar datos para la vista del PDF
        $data = [
            'movimientos' => $movimientos,
            'fechaGeneracion' => Carbon::now()->format('d-m-Y H:i:s'),
            'filtrosAplicados' => [
                'Búsqueda' => $search ?: 'Ninguno',
                'Fecha Inicio' => $fechaInicio ?: 'Todas',
                'Fecha Fin' => $fechaFin ?: 'Todas',
                'Beneficio' => $selectedBeneficio ? (Beneficio::find($selectedBeneficio)->descripcion ?? 'Desconocido') : 'Todos',
                'Tipo de Movimiento' => str_replace('_', ' ', $selectedTipoMovimiento) ?: 'Todos',
            ],
            'logoBase64' => $logoBase64, // Pasar el logo Base64
            'userName' => Auth::check() ? Auth::user()->name : 'N/A', // Pasar el nombre de usuario
        ];

        // Cargar la vista del PDF y generar el stream
        $pdf = Pdf::loadView('reportes.reporte_movimientos_stock', $data);
        return $pdf->stream('reporte_movimientos_stock_' . Carbon::now()->format('Ymd_His') . '.pdf');
    }

    /**
     * Genera un reporte PDF de entregas por persona con filtros.
     * @param Request $request Los parámetros de filtro (id_persona, fechaInicio, fechaFin).
     * @return \Illuminate\Http\Response
     */
    public function reporteEntregasPorPersonaPdf(Request $request)
    {
        $idPersona = $request->query('id_persona');
        $fechaInicio = $request->query('fechaInicio');
        $fechaFin = $request->query('fechaFin');

        $persona = Persona::find($idPersona);

        if (!$persona) {
            abort(404, 'Persona no encontrada para generar el reporte.');
        }

        $query = Entrega::where('persona_id', $idPersona)
                        ->with(['items.beneficio', 'persona']);

        if ($fechaInicio) {
            $query->whereDate('fecha_entrega', '>=', $fechaInicio);
        }

        if ($fechaFin) {
            $query->whereDate('fecha_entrega', '<=', $fechaFin);
        }

        $entregas = $query->orderBy('fecha_entrega', 'desc')->get();

        // Cargar y convertir el logo a Base64
        $logoPath = public_path('img/logo_oac.jpg');
        $logoBase64 = null;
        if (File::exists($logoPath)) {
            $type = pathinfo($logoPath, PATHINFO_EXTENSION);
            $data = File::get($logoPath);
            $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        }

        $data = [
            'persona' => $persona,
            'entregas' => $entregas,
            'fechaGeneracion' => Carbon::now()->format('d-m-Y H:i:s'),
            'filtrosAplicados' => [
                'Persona' => $persona->primer_nombre . ' ' . $persona->primer_apellido . ' (C.I: ' . $persona->cedula . ')',
                'Fecha Inicio' => $fechaInicio ?: 'Todas',
                'Fecha Fin' => $fechaFin ?: 'Todas',
            ],
            'logoBase64' => $logoBase64, // Pasar el logo Base64
            'userName' => Auth::check() ? Auth::user()->name : 'N/A', // Pasar el nombre de usuario
        ];

        $pdf = Pdf::loadView('reportes.reporte_entregas_persona', $data);
        return $pdf->stream('reporte_entregas_' . $persona->cedula . '_' . Carbon::now()->format('Ymd_His') . '.pdf');
    }
}