<div>

@section('plugins.datatables', true)

<div class="card" wire:ignore>
    <div class="card-header">
        <h3 class="card-title">Lista de Personas</h3>
        <div class="card-tools">
            <!-- Buttons, labels, and many other things can be placed here! -->
            <!-- Here is a label for example -->
           <!-- <span class="badge badge-primary">Label</span>-->

        </div>
    <!-- /.card-tools -->
    </div>
    <!-- /.card-header -->
    <div class="card-body">
    <table id="personas" style="width:100%" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Nac</th>
                    <th>Cedula</th>
                    <th>Primer Apellido</th>
                    <th>Segundo Apellido</th>
                    <th>Primer Nombre</th>
                    <th>Segundo Nombre</th>
                    <th>Asignaciones</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>

                @foreach($personas as $persona)
                <tr wire:key="$persona-{{$persona->id}}">
                    <td>{{$persona->nacionalidad}}</td>
                    <td>{{$persona->cedula}}</td>
                    <td>{{$persona->primer_apellido}}</td>
                    <td>{{$persona->segundo_apellido}}</td>
                    <td>{{$persona->primer_nombre}}</td>
                    <td>{{$persona->segundo_nombre}}</td>
                    <td>

                        <a class="btn btn-xs btn-default text-secondary mx-1 shadow" title="Asignaciones" href="{{ route('beneficios.persona', $persona->id) }}" >
                            <i class="fa fa-lg fa-fw fa-gifts"></i>
                        </a>
                     
                    </td>
                    <td>

                        <a class="btn btn-xs btn-default text-info mx-1 shadow" title="Detalle" href="{{ route('personas.detail', $persona->id) }}" >
                            <i class="fa fa-lg fa-fw fa-eye"></i>
                        </a>
 
                        @can('personas.edit')
                        <a class="btn btn-xs btn-default text-primary mx-1 shadow" title="Editar" href="{{ route('personas.edit', $persona->id) }}" >
                            <i class="fa fa-lg fa-fw fa-pen"></i>
                        </a>
                        @endcan
                        @can('personas.destroy')
                        <button type="button" class="btn btn-xs btn-default text-danger mx-1 shadow" title="Eliminar"  href='javascript::void(0)' wire:click='deleteConfirmation({{ $persona->id }})'>
                            <i class="fa fa-lg fa-fw fa-trash"></i>
                        </button>
                        @endcan
                    </td>
                </tr>
                @endforeach

            
    </table>
    </div>
    <!-- /.card-body -->
    <div class="card-footer">
       Lista de personas registradas en el sistema
    </div>
    <!-- /.card-footer -->

</div>
<!-- /.card -->


</div>

