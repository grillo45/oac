<!DOCTYPE html>
<html>
<head>
    <title>Memo No. {{ $memo->numero_documento }}</title>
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
        <h3>MEMORANDUM</h3>
        <h4>No. {{ $memo->numero_documento }}</h4>
    </div>

    <div class="date">
        Caracas, {{ $memo->fecha_emision->translatedFormat('d \d\e F \d\e Y') }}
    </div>

    <div class="recipient">
        **PARA:** {{ $memo->destinatario ?? '[Destinatario del Memo]' }}<br>
        **DE:** {{ $memo->firmante ?? '[Firmante del Memo]' }}
    </div>

    <div class="subject">
        **ASUNTO:** {{ $memo->asunto }}
    </div>

    <div class="content">
        <p>Por medio del presente, se informa que [**TEXTO PRECARGADO BASE DEL MEMO AQUÍ**].</p>
        <p>Este memo tiene como finalidad comunicar [**OTRO TEXTO PRECARGADO RELEVANTE**].</p>

        @if($memo->contenido)
            <p>Adicionalmente: {{ $memo->contenido }}</p>
        @endif

        <p>Sin más a que hacer referencia.</p>
    </div>

    <div class="signature">
        Atentamente,<br><br><br>
        <div class="signature-line"></div>
        {{ $memo->firmante ?? '[Nombre del Firmante]' }}<br>
        [Cargo del Firmante]
    </div>
</body>
</html>