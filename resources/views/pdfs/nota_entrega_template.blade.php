<!DOCTYPE html>
<html>
<head>
    <title>Nota de Entrega No. {{ $nota->id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 2cm;
            font-size: 11pt;
            line-height: 1.5;
        }
        .header {
            text-align: center;
            margin-bottom: 1cm;
        }
        .details {
            margin-bottom: 1cm;
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 5px;
        }
        .content {
            text-align: justify;
            margin-bottom: 1cm;
        }
        .signature {
            text-align: center;
            margin-top: 2cm;
        }
        .signature-line {
            border-top: 1px solid black;
            width: 50%;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>[LOGO O ENCABEZADO DE TU INSTITUCIÓN AQUÍ]</h1>
        <h2>{{ $nombre_oficina ?? 'OFICINA DE ATENCIÓN AL CIUDADANO' }}</h2>
        <h3>NOTA DE ENTREGA DE BENEFICIO</h3>
        <h4>No. Interno: {{ $nota->id }}</h4>
    </div>

    <div class="details">
        <p><strong>Fecha de Emisión:</strong> {{ $nota->fecha_emision->translatedFormat('d \d\e F \d\e Y') }}</p>
        <p><strong>Persona Beneficiada:</strong> {{ $nota->persona->primer_nombre }} {{ $nota->persona->primer_apellido }} (C.I. {{ $nota->persona->cedula }})</p>
        <p><strong>Beneficio Entregado:</strong> {{ $nota->beneficio->descripcion }}</p>
        <p><strong>Fecha Efectiva de Entrega:</strong> {{ $nota->fecha_efectiva_beneficio->translatedFormat('d \d\e F \d\e Y') }}</p>
        @if($nota->cantidad_entregada)
            <p><strong>Cantidad Entregada:</strong> {{ $nota->cantidad_entregada }} {{ ($nota->beneficio->descripcion === 'Proteínas') ? 'Kg' : 'unidades' }}</p>
        @endif
    </div>

    <div class="content">
        <p>Por medio de la presente, se certifica la entrega del beneficio denominado **"{{ $nota->beneficio->descripcion }}"** a la persona **{{ $nota->persona->primer_nombre }} {{ $nota->persona->primer_apellido }}**, identificada con Cédula de Identidad **{{ $nota->persona->cedula }}**, con fecha efectiva de entrega el día **{{ $nota->fecha_efectiva_beneficio->translatedFormat('d \d\e F \d\e Y') }}**.</p>

        @if($nota->cantidad_entregada)
            <p>La cantidad de ítems entregados es de: **{{ $nota->cantidad_entregada }}** {{ ($nota->beneficio->descripcion === 'Proteínas') ? 'Kg de proteínas' : (($nota->beneficio->descripcion === 'Bolsas CLAP') ? 'bolsas CLAP' : 'unidades') }}.</p>
        @endif

        <p>El beneficio fue entregado conforme a las políticas de la {{ $nombre_oficina ?? 'Oficina de Atención al Ciudadano' }}.</p>

        @if($nota->contenido)
            <p>Observaciones adicionales: {{ $nota->contenido }}</p>
        @endif
    </div>

    <div class="signature">
        Recibido Conforme:<br><br><br>
        <div class="signature-line"></div>
        {{ $nota->persona->primer_nombre }} {{ $nota->persona->primer_apellido }}<br>
        C.I. {{ $nota->persona->cedula }}<br><br>
        Entregado por:<br><br><br>
        <div class="signature-line"></div>
        {{ $nota->firmante ?? '[Nombre del Firmante]' }}<br>
        [Cargo del Firmante]
    </div>
</body>
</html>