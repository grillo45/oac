<div>

<div class="card" wire:ignore>
    <div class="card-header">
        <h3 class="card-title">Historico de entregas</h3>
        <div class="card-tools">
            <!-- Buttons, labels, and many other things can be placed here! -->
            <!-- Here is a label for example -->
            <!--<span class="badge badge-primary">Label</span>-->

        </div>
    <!-- /.card-tools -->
    </div>
    <!-- /.card-header -->
    <div class="card-body">
    <table id="personas" style="width:100%" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cedula</th>
                    <th>Primer Apellido</th>
                    <th>Primer Nombre</th>
                    <th>Beneficio</th>
                    <th>Fecha de Entrega</th>
                </tr>
            </thead>
            <tbody>

                @foreach($historicos as $historico)
                <tr">
                    <tr>
                        <td>{{ $historico->id }}</td>
                        <td>{{ $historico->cedula }}</td>
                        <td>{{ $historico->primer_nombre }}</td>
                        <td>{{ $historico->primer_apellido }}</td>
                        <td>{{ $historico->descripcion }}</td>
                        <td>{{ $historico->fecha_entrega }}</td>
                    </tr>
                @endforeach

            </tbody>
            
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