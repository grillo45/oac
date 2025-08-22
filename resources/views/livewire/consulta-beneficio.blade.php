<div>

    <div class="card card-info">
    <div class="card-header">
        <h3 class="card-title">Consulta de Entregas por Beneficios</h3>
        <div class="card-tools">
            <!-- Buttons, labels, and many other things can be placed here! -->
            <!-- Here is a label for example -->
            <!--<span class="badge badge-primary">Label</span>-->
        </div>
        <!-- /.card-tools -->
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <form wire:submit="consulta">   

            <div class="row">

                <div class="col-sm-3">
                    <div class="form-group">
                    <label>Seleccione Beneficio:</label>
                        <select class="form-control select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" wire:model.live="beneficioSelected" required>
                            <option value = "">Seleccione el Beneficio</option>
                            @foreach ($beneficios as $beneficio)
                                <option  value="{{ $beneficio->id }}">{{ $beneficio->descripcion }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-sm-3">
                    <label>Seleccione rango de Fecha:</label>
                    <div class="input-group mb-3">
                    <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                    </div>
                        <input type="date" class="form-control" wire:model.live="fechaIni" required>
                    </div>
                </div>

                <div class="col-sm-3" style='margin-top:32px;'>
                    <!--<label>Fecha:</label>-->
                    <div class="input-group mb-3">
                    <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-calendar "></i></span>
                    </div>
                        <input type="date" class="form-control" wire:model.live="fechaFin" required>
                    </div>
                </div>
                
                <div class="col-sm-2" style='margin-top:32px;'>
                    <button type="submit" class="btn btn-info">Consultar</button>
                </div>

            </div>
        </form>  
    </div>
    <!-- /.card-body -->
    <div class="card-footer">
        @if(!empty($entregas))

            <a type="button" class="btn btn-light float-right" style='margin:5px' href="{{ route('reporte.beneficio', [$beneficioId, $VfechaIni, $VfechaFin]) }}" target="_blank"><i class="fa solid fa-file-pdf"></i>  Imprimir</a> 

            <table id="personas" style="width:100%" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th id='titulo'>Nac</th>
                        <th id='titulo'>Cédula</th>
                        <th id='titulo'>Apellido</th>
                        <th id='titulo'>Nombre</th>
                        <th id='titulo'>Beneficio</th>
                        <th id='titulo'>Fecha Entrega</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($entregas as $entrega)
                    <tr>
                        <td id="texto">{{ $entrega->nacionalidad }}</td>
                        <td id="texto">{{ $entrega->cedula }}</td>
                        <td id="texto">{{ $entrega->primer_apellido }}</td>
                        <td id="texto">{{ $entrega->primer_nombre }}</td>
                        <td id="texto">{{ $entrega->descripcion }} </td>
                        <td id="texto">{{ $date = \Carbon\Carbon::parse($entrega->fecha_entrega)->format('d-m-Y')}}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif            
    </div>
    <!-- /.card-footer -->
    </div>
    <!-- /.card -->
</div>
