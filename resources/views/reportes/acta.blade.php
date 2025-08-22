<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    {{-- <link rel="stylesheet" href=" {{ public_path('css/bootstrap.css') }} "> --}}
    
    <title>Acta de Entrega</title>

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

    <div >
        <table rules=all>
            <tr>
                <td rowspan="6">
                    <!-- Asegúrate de que la ruta de la imagen sea correcta -->
                    <img src="{{ public_path('img/logo_oac.jpg') }}" style="width: 100px; height: auto; display: block; margin: 0 auto;"/>
                </td>

                <td rowspan="6">
                    <center>
                        <span id="titulo-centrado">República Bolivariana de Venezuela</span><br>
                        <span id="titulo">Ministerio del Poder Popular para la Alimentación</span><br>
                        <span id="titulo">Oficina de Atención al Ciudadano</span><br>
                        <br>
                        <span id="titulo">Área Atención al Ciudadano</span><br>
                    </center>
                </td>
                <td>
                    <span id="titulo">
                        1.- Fecha
                    </span> 
                </td>
            </tr>
            <tr>
                <td>
                    <p id="texto">{{ $fecha_entrega_formateada }}</p> {{-- ¡CORREGIDO! Usar la fecha formateada --}}
                </td>
            </tr>
             <tr>
                <td>
                    <span id="titulo">
                        2.- Nº de Expediente
                    </span>
                </td>
            </tr>
                <tr>
                    <td>
                        {{-- Si tienes un número de expediente en el modelo Entrega, puedes ponerlo aquí: $entrega->numero_expediente ?? '' --}}
                    </td>
                </tr>
                <tr>
                    <td>
                        <span id="titulo">
                            3.- Nº de ACTA
                        </span>
                    </td>
                </tr>
                <tr>
                    <td>
                        <p>
                            <span id="titulo">OAC - {{ $entrega->id ?? '' }}</span> {{-- ¡CORREGIDO! Usar el ID de la Entrega --}}
                        </p>
                    </td>
                </tr>
            </tr>
        </table>

        <table style="background-color: #f4f4f4;">
            <center>
                <h1 >Datos del Beneficiario</h1>
            </center>
        </table>

        <table rules=all>
            <tr>
                <td colspan="3">
                    <span id="titulo">Apellido(s) y Nombre(s):</span><br>
                    <p id="texto">{{$persona->primer_apellido}} {{$persona->segundo_apellido}} {{ $persona->primer_nombre }} {{ $persona->segundo_nombre }}</p>
                </td>
                <td>
                    <span id="titulo">Documento de Identificación:</span><br>
                    <p id="texto">{{ $persona->nacionalidad }}:{{ $persona->cedula }}</p>
                </td>
            </tr>
            <tr>
                <td>
                    <span id="titulo">Número de Carga Familiar:</span>
                </td>
                <td>
                    <span id="titulo">Menores:</span><span id="texto"> {{$persona->carga_menores}}</span><br>
                </td>
                <td>
                    <span id="titulo">Adultos:</span><span id="texto"> {{$persona->carga_adultos}}</span><br>

                </td>
                <td rowspan="2">
                    <span id="titulo">Comité Local de Abastecimiento y Producción:</span>
                    <p id="texto">{{$persona->clap}}</p><br>
                </td>
            </tr>
            <tr>
                <td colspan="3">
                    <span id="titulo">Consejo Comunal:</span><span id="texto"> {{$persona->consejo_comunal}}</span>
                </td>
            </tr>
            <tr>
                <td>
                    <span id="titulo">Estado:</span>
                    <p id="texto">{{$estadoPersona->estado ?? ''}}</p> {{-- ¡CORREGIDO! Usar ?? para evitar errores si es nulo --}}
                </td>
                <td colspan="2">
                    <span id="titulo">Municipio:</span>
                    <p id="texto">{{$municipioPersona->municipio ?? ''}}</p> {{-- ¡CORREGIDO! Usar ?? para evitar errores si es nulo --}}
                </td>
                <td>
                    <span id="titulo">Parroquia:</span>
                    <p id="texto">{{$parroquiaPersona->parroquia ?? ''}}</p> {{-- ¡CORREGIDO! Usar ?? para evitar errores si es nulo --}}
                </td>
            </tr>
            <tr>
                <td colspan="3">
                    <span id="titulo">Dirección de Habitación:</span>
                    <p id="texto">{{$persona->direccion}}</p>
                </td>
                <td>
                    <span id="titulo">Teléfono:</span>
                    <p id="texto">{{$persona->telefono}}</p>
                </td>
                
            </tr>
            <tr>
                <td colspan="4">
                    <span id="titulo">Exposición:</span><br>
                <p id="texto"> En Caracas, a los
                    {{ \Carbon\Carbon::parse($fecha_entrega_formateada)->format('d') }} {{-- ¡CORREGIDO! Usar la fecha de la entrega --}}
                    dias del mes de
                    {{ $mes }}
                    del año
                    {{ \Carbon\Carbon::parse($fecha_entrega_formateada)->format('Y') }} {{-- ¡CORREGIDO! Usar la fecha de la entrega --}}
                    , el
                    <span id="titulo">Ministerio del Poder Popular para la Alimentación, a través de la Oficina de Atención al Ciudadano, </span>
                    ubicada en la Avenida Andrés Bello, Edificio Las Fundaciones, PB. Local Nº 12, hace entrega en calidad de donación de:
                </p>
                    <div>
                        {{-- ¡CORREGIDO! Iterar sobre $entregas_items y acceder a las propiedades correctas --}}
                        @forelse($entregas_items as $item)
                            <span id="texto">.- {{ $item->cantidad }} {{ $item->beneficio->descripcion }}<span><br>
                        @empty
                            <span id="texto">.- No se detallaron beneficios para esta entrega.</span><br>
                        @endforelse
                    </div>
                <p id="titulo">
                    LA DONACIÓN REALIZADA NO PODRA SER VENDIDA, YA QUE PUEDE ACARREAR SANCIONES PENALES
                </p>
                <p>
                    <span id="titulo">DONACIÓN</span><span id="texto"> que se realiza en presencia de la ciudadana,</span><span id="titulo"> Vanessa Cristy Pepín de Marín</span>,
                    <span id="texto">titular de la Cédula de Identidad Nº V-14.518.552 en su carácter de
                    Directora General de la Oficina de Atención Ciudadana.</span>
                </p>
                </td>
            </tr>
        </table>
        <table rules=all>
            <tr>
                <td>
                    <p id="titulo-centrado">Recibido por:</p>
                    <p id="titulo-centrado">________________</p>
                    <p id="texto">{{$persona->primer_nombre}} {{$persona->primer_apellido}}</p>
                    <p id="texto">C.I. {{$persona->nacionalidad}}-{{$persona->cedula}}</p>
                </td>
                <td>
                    <p id="titulo-centrado">Elaborado por:</p>
                    <p id="titulo-centrado">________________</p>
                    <p id="texto">NOMBRE DE QUIEN ELABORA</p> {{-- Puedes reemplazar esto con una variable si la pasas --}}
                    <p id="texto">CARGO DE QUIEN ELABORA</p> {{-- Puedes reemplazar esto con una variable si la pasas --}}
                </td>
                <td>
                    <p id="titulo-centrado">Revisado por:</p>
                    <p id="titulo-centrado">________________</p>
                    <p id="texto">VANESSA CRISTY PEPÍN DE MARÍN</p>
                    <p id="texto">DIRECTORA GENERAL DE LA OFICINA DE ATENCIÓN CIUDADANA</p>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>