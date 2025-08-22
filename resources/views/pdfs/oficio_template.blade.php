<!DOCTYPE html>
<html>
<head>
    <title>Oficio No. {{ $oficio->numero_documento }}</title>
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
        .date {
            text-align: right;
            margin-bottom: 0.5cm;
        }
        .recipient, .subject {
            margin-bottom: 0.5cm;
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
        <h3>OFICIO</h3>
        <h4>No. {{ $oficio->numero_documento }}</h4>
    </div>

    <div class="date">
        Caracas, {{ $oficio->fecha_emision->translatedFormat('d \d\e F \d\e Y') }}
    </div>

    @if($oficio->destinatario)
        <div class="recipient">
            Ciudadano(a): <br>
            {{ $oficio->destinatario }}<br>
            Presente.-
        </div>
    @endif

    <div class="subject">
        **ASUNTO:** {{ $oficio->asunto }}
    </div>

    <div class="content">
        <p>Por medio del presente, me dirijo a usted en la oportunidad de hacer de su conocimiento que la {{ $nombre_oficina ?? 'Oficina de Atención al Ciudadano' }} ha procedido a [**TEXTO PRECARGADO BASE DEL OFICIO, EJ: realizar el seguimiento del caso N° X**].</p>

        <p>Este oficio sirve para dejar constancia de [**DETALLE ADICIONAL PRECARGADO RELEVANTE**].</p>

        @if($oficio->contenido)
            <p>Adicionalmente: {{ $oficio->contenido }}</p>
        @endif

        <p>Sin otro particular al que hacer referencia, me despido de usted.</p>
    </div>

    <div class="signature">
        Atentamente,<br><br><br>
        <div class="signature-line"></div>
        {{ $oficio->firmante ?? '[Nombre del Firmante]' }}<br>
        [Cargo del Firmante]
    </div>
</body>
</html>