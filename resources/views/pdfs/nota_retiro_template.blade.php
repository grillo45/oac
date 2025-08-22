<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota de Retiro</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 2.5cm; /* Márgenes estándar para documentos */
            font-size: 11pt;
            line-height: 1.5;
            color: #333;
        }
        .header-top {
            text-align: left;
            font-size: 10pt;
            margin-bottom: 5px;
        }
        .header-date {
            text-align: right;
            font-size: 10pt;
            margin-bottom: 20px;
        }
        h1 {
            text-align: center;
            font-size: 16pt;
            margin-bottom: 30px;
            color: #333;
            text-transform: uppercase;
        }
        .content-paragraph {
            text-align: justify;
            margin-bottom: 40px;
        }
        .bold {
            font-weight: bold;
        }
        .signature-section {
            margin-top: 60px;
            width: 100%;
            display: table; /* Usamos table para las columnas */
            table-layout: fixed;
            border-collapse: collapse;
        }
        .signature-cell {
            display: table-cell;
            width: 50%;
            padding: 10px;
            text-align: center;
            vertical-align: top;
            border: 1px solid #000; /* Borde para los cuadros */
        }
        .signature-cell.empty {
            border: 1px solid #000; /* Borde para el cuadro en blanco */
        }
        .signature-line {
            border-top: 1px solid #000;
            margin-top: 50px; /* Espacio para la firma */
            margin-bottom: 5px;
        }
        .stamp-space {
            height: 70px; /* Espacio para el sello (aprox 6-7cm) */
            margin-bottom: 10px;
        }
        .footer-image {
            width: 100%;
            height: auto;
            margin-top: 30px;
            text-align: center;
        }
        .footer-image img {
            max-width: 100%; /* Ajusta el tamaño de tu imagen de pie de página */
            height: auto;
        }
        .footer-text {
            text-align: center;
            font-size: 8pt;
            color: #666;
            margin-top: 10px;
        }
        .footer-line {
            border-top: 1px solid #666; /* Línea continua gris */
            margin-top: 15px;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="header-top">
        <p>OAC-{{ $mes_anio_oac }}</p>
    </div>

    <div class="header-date">
        <p>CARACAS, {{ $fecha_caracas }}</p>
    </div>

    <h1>NOTA DE RETIRO</h1>

    <div class="content-paragraph">
        <p>En Caracas, a los {{ $dia_letra_parentesis }} del mes {{ $mes_letra }} de {{ $anio_numero }}, se levanta la presente acta, para dejar constancia de un retiro de: <span class="bold">{{ $cantidad_letras }} ({{ $cantidad_numeros }})</span> unidades de <span class="bold">{{ $beneficio_nombre }}</span>, al COMEDOR MINPPAL, ubicado en el piso 2, las cuales serán destinadas para ser entregadas en <span class="bold">CALIDAD DE DONACIÓN</span>, a los <span class="bold">CASOS MINISTERIALES</span> asignados por la <span class="bold">OAC</span>, así como a la ciudadanía que asiste diariamente solicitando ayuda previo al estudio social.</p>
    </div>

    <div class="signature-section">
        <div class="signature-cell">
            <p class="bold">Recibido por:</p>
            <div class="stamp-space">
                <!-- Espacio para el sello (6-7cm de alto) -->
            </div>
            <div class="signature-line"></div>
            <p class="bold">{{ $persona_recibe['nombre'] }}</p>
            <p>C.I. {{ $persona_recibe['cedula'] }}</p>
        </div>
        <div class="signature-cell">
            <p class="bold">Entregado por:</p>
            <div class="stamp-space">
                <!-- Espacio para el sello (6-7cm de alto) -->
            </div>
            <div class="signature-line"></div>
            <p class="bold">{{ $persona_entrega['nombre'] }}</p>
            <p>{{ $persona_entrega['cargo'] }}</p>
        </div>
    </div>

    <div class="footer-line"></div>
    <div class="footer-text">
        <p>Ministerio del Poder Popular para la Alimentación</p>
        <p>Av. Andrés Bello, Edificio La Revolución planta baja local 12, Municipio Libertador Caracas-Venezuela</p>
        <p>Telf: (0212)507.27.82-(0212)507.27.86</p>
    </div>
    <div class="footer-image">
        <!-- Coloca la ruta a tu imagen de pie de página aquí -->
        <!-- Ejemplo: <img src="{{ public_path('assets/img/tu_imagen_pie_pagina.png') }}" alt="Pie de Página"> -->
    </div>
</body>
</html>