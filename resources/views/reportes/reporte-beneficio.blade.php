<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte General de Entregas</title>

    <style>
        table {
            border: 2px solid #000;
            border-collapse: collapse;
            margin: 5px auto;
            width:100%
        }

        h1{
            font-family: Verdana, Geneva, Tahoma, sans-serif ;
            font-size: 20px;
            
        }

        h2{
            font-family: Verdana, Geneva, Tahoma, sans-serif ;
            font-size: 18px;
            text-align: center;
        }

        p {
            font-family: Verdana, Geneva, Tahoma, sans-serif ;
            text-align: justify;
        }

        div{
            margin-left: 2%;
            margin-right: 2%;
        }

        #titulo-centrado{
            font-size: 15px;
            font-weight: bold; 
            font-family: Verdana, Geneva, Tahoma, sans-serif ;
            text-align: center;
        }

        #titulo{
            font-size: 15px;
            font-weight: bold; 
            font-family: Verdana, Geneva, Tahoma, sans-serif ;
            text-align: justify;
        }

        #texto{
            font-size: 13px;
            font-family: Verdana, Geneva, Tahoma, sans-serif ;
            text-align: justify;
        }

    </style>


</head>
<body>
    <div>
        <table rules=all>
            <tr>
                <td rowspan='4' colspan='2'> 
                    <img src="{{ public_path('img/logo_oac.jpg') }}"/>
                </td>
                <td rowspan='4' colspan='3'> 
                    <center>
                        <span id="titulo-centrado">República Bolivariana de Venezuela</span><br>
                        <span id="titulo">Ministerio del Poder Popular para la Alimentación</span><br>
                        <span id="titulo">Oficina de Atención al Ciudadano</span><br>
                        <br>
                        <span id="titulo">Área Atención al Ciudadano</span><br>
                    </center>
                </td>
                <td colspan='1'>
                    <span id="titulo">Desde:</span>
                </td>
            </tr>
            <tr>
                <td colspan='1' id="texto">
                    {{ \Carbon\Carbon::parse($f1)->format('d-m-Y')}}
                </td>
            </tr>
            <tr>
                <td colspan='1'>
                    <span id="titulo">Hasta:</span>
                </td>
            </tr>
            <tr>
                <td colspan='1' id="texto">
                    {{ \Carbon\Carbon::parse($f2)->format('d-m-Y')}}
                </td>
            </tr>
            <tr>
                <td colspan=6 style="background-color: #f4f4f4;">
                    <h2>Reporte de entregas beneficio: {{$beneficio}} </h2>
                </td>
            </tr>
            <tr>
                <td id='titulo'>#</td>
                <td id='titulo'>Nac</td>
                <td id='titulo'>Cédula</td>
                <td id='titulo'>Apellido</td>
                <td id='titulo'>Nombre</td>
                <td id='titulo'>Fecha Entrega</td>
            </tr>
            @foreach ($entregas as $entrega)
            <tr>
                <td id="texto">{{ ++$i }}</td>
                <td id="texto">{{ $entrega->nacionalidad }}</td>
                <td id="texto">{{ $entrega->cedula }}</td>
                <td id="texto">{{ $entrega->primer_apellido }}</td>
                <td id="texto">{{ $entrega->primer_nombre }}</td>
                <td id="texto">{{ $date = \Carbon\Carbon::parse($entrega->fecha_entrega)->format('d-m-Y')}}</td>
            </tr>
            @endforeach
            <tr>
                <td colspan=6 id='titulo'>    
                    Total de Entregas otorgadas: {{ $i }}
                </td>    
            </tr>
        </table>
        <table rules=all>
            <tr>
                <td id='titulo-centrado'>
                                                  <br>
                    VANESSA CRISTY PEPÍN DE MARÍN <br>
                                                  <br>
                                                  <br>
                    _____________________________ <br>
                          Directora General       <br>
                                                  <br> 
                </td>
            </tr>
        </table>
    </div>
</body>
</html>