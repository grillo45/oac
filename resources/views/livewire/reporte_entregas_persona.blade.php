<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Entregas por Persona</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            margin: 20px;
        }
        h1 {
            text-align: center;
            font-size: 18px;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
            vertical-align: top;
            font-size: 10px; /* Ajustar tamaño de fuente para celdas */
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .filters {
            margin-bottom: 20px;
            border: 1px solid #eee;
            padding: 10px;
            background-color: #f9f9f9;
        }
        .filters p {
            margin: 2px 0;
            font-size: 10px;
        }
        .footer {
            text-align: center;
            font-size: 8px;
            margin-top: 30px;
        }

        /* Estilos específicos para el encabezado del PDF, basados en tu ejemplo */
        .header-table {
            border: 2px solid #000;
            border-collapse: collapse;
            margin: 5px auto;
            width: 100%;
        }
        .header-table td {
            border: 1px solid #000;
            padding: 4px;
            vertical-align: middle;
        }
        .header-table #titulo-centrado {
            font-size: 13px;
            font-weight: bold;
            text-align: center;
        }
        .header-table #titulo {
            font-size: 13px;
            font-weight: bold;
            text-align: justify;
        }
        .header-table #texto {
            font-size: 11px;
            text-align: justify;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td rowspan="4" colspan="2" style="width: 15%;">
                {{-- Usando la imagen Base64 --}}
                @if($logoBase64)
                    <img src="{{ $logoBase64 }}" style="width: 80px; height: auto; display: block; margin: 0 auto;"/>
                @else
                    <!-- Opcional: Texto o placeholder si el logo no se carga -->
                    <span>Logo OAC</span>
                @endif
            </td>
            <td rowspan="4" colspan="4" class="text-center" style="width: 65%;">
                <span id="titulo-centrado">República Bolivariana de Venezuela</span><br>
                <span id="titulo-centrado">Ministerio del Poder Popular para la Alimentación</span><br>
                <span id="titulo-centrado">Oficina de Atención al Ciudadano</span><br>
                <br>
                <span id="titulo-centrado">Área Atención al Ciudadano</span><br>
            </td>
            <td colspan="1" style="width: 20%;">
                <span id="titulo">Fecha de Reporte:</span>
            </td>
        </tr>
        <tr>
            <td colspan="1" id="texto">
                {{ $fechaGeneracion }}
            </td>
        </tr>
        <tr>
            <td colspan="1">
                <span id="titulo">Usuario:</span>
            </td>
        </tr>
        <tr>
            <td colspan="1" id="texto">
                {{ $userName }}
            </td>
        </tr>
    </table>

    <div style="margin-left: 2%; margin-right: 2%;">
        <table style="margin-top: 10px;">
            <tr>
                <td colspan="4" style="background-color: #f4f4f4;" class="text-center">
                    <h1>Reporte de Entregas para Persona</h1>
                </td>
            </tr>
            <tr>
                <td colspan="4">
                    <div class="filters">
                        <p><strong>Filtros Aplicados:</strong></p>
                        @foreach($filtrosAplicados as $key => $value)
                            <p><strong>{{ $key }}:</strong> {{ $value }}</p>
                        @endforeach
                    </div>
                </td>
            </tr>
            <tr>
                <th style="font-size: 11px;">ID Entrega</th>
                <th style="font-size: 11px;">Fecha Entrega</th>
                <th style="font-size: 11px;">Beneficio</th>
                <th style="font-size: 11px;">Cantidad</th>
            </tr>
            @forelse($entregas as $entrega)
                @if($entrega->items->isNotEmpty())
                    @foreach($entrega->items as $item)
                        <tr>
                            <td>{{ $entrega->id }}</td>
                            <td>{{ $entrega->fecha_entrega->format('d-m-Y') }}</td>
                            <td>{{ $item->beneficio->descripcion ?? 'N/A' }}</td>
                            <td>{{ $item->cantidad }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td>{{ $entrega->id }}</td>
                        <td>{{ $entrega->fecha_entrega->format('d-m-Y') }}</td>
                        <td colspan="2">Sin beneficios asignados para esta entrega.</td>
                    </tr>
                @endif
            @empty
                <tr>
                    <td colspan="4" class="text-center">No se encontraron entregas para esta persona con los filtros aplicados.</td>
                </tr>
            @endforelse
            <tr>
                <td colspan="4" class="text-center" style="font-weight: bold; font-size: 11px;">
                    Total de Entregas en el Reporte: {{ $entregas->count() }}
                </td>
            </tr>
        </table>
        <table class="header-table" style="margin-top: 30px;">
            <tr>
                <td class="text-center" style="border: none;">
                    <br>
                    VANESSA CRISTY PEPÍN DE MARÍN <br>
                    <br>
                    <br>
                    _____________________________ <br>
                    Directora General <br>
                    <br>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>