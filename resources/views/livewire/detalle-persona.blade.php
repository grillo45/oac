<div>
    <div class="card card-info">
        <div class="card-header">
            <h3 class="card-title">Detalle Registro</h3>
        </div>

        <div class="card-body">

            <div class="row">
                <div class="col-sm-6">
                    <label>Nacionalidad</label>
                    <div class="input-group mb-3">
                    <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-address-card"></i></span>
                    </div>
                        <input type="text" class="form-control" wire:model="nacionalidad" disabled>
                    </div>
                </div>

                <div class="col-sm-6">
                    <label>Cedula</label>
                    <div class="input-group mb-3">
                    <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-address-card "></i></span>
                    </div>
                        <input type="text" class="form-control" wire:model="cedula" disabled>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-6">
                    <label>Primer Apellido</label>
                    <div class="input-group mb-3">
                    <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    </div>
                        <input type="text" class="form-control" wire:model="primer_apellido" disabled>
                    </div>
                </div>

                <div class="col-sm-6">
                    <label>Segundo Apellido</label>
                    <div class="input-group mb-3">
                    <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    </div>
                        <input type="text" class="form-control" wire:model="segundo_apellido" disabled>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-6">
                    <label>Primer Nombre</label>

                    <div class="input-group mb-3">
                    <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    </div>
                        <input type="text" class="form-control" wire:model="primer_nombre"  disabled>
                    </div>
                </div>

                <div class="col-sm-6">
                    <label>Segundo Nombre</label>
                    <div class="input-group mb-3">
                    <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    </div>
                        <input type="text" class="form-control" wire:model="segundo_nombre" disabled>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6">
                    <label>Consejo Comunal</label>
                    <div class="input-group mb-3">
                    <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-users "></i></span>
                    </div>
                        <input type="text" class="form-control" wire:model="consejo_comunal" disabled>
                    </div>
                </div>

                <div class="col-sm-6">
                    <label>Clap</label>
                    <div class="input-group mb-3">
                    <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-users "></i></span>
                    </div>
                        <input type="text" class="form-control" wire:model="clap" disabled>
                    </div>
                </div>
            </div>
            

            <div class="row">
                <div class="col-sm-4">
                    <label>Estado</label>

                    <div class="input-group mb-3">
                    <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-map-marker"></i></span>
                    </div>
                        <input type="text" class="form-control" wire:model="nombreEstado"  disabled>
                    </div>
                </div>


                <div class="col-sm-4">
                    <label>Municipio</label>

                    <div class="input-group mb-3">
                    <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-map-marker"></i></span>
                    </div>
                        <input type="text" class="form-control" wire:model="nombreMunicipio"  disabled>
                    </div>
                </div>

                <div class="col-sm-4">
                    <label>Parroquia</label>

                    <div class="input-group mb-3">
                    <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-map-marker"></i></span>
                    </div>
                        <input type="text" class="form-control" wire:model="nombreParroquia"  disabled>
                    </div>
                </div>

                </div>


            <div class="row">
                <div class="col-sm-6">
                    <label>Carga Familiares Adultos</label>
                    <div class="input-group mb-3">
                    <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-users"></i></span>
                    </div>
                        <input type="text" class="form-control" wire:model.live="carga_adultos" disabled>
                    </div>
                </div>

                <div class="col-sm-6">
                    <label>Carga Familiares Menores</label>
                    <div class="input-group mb-3">
                    <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-users"></i></span>
                    </div>
                        <input type="text" class="form-control" wire:model="carga_menores" disabled>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-6">
                    <label>Direccion</label>
                    <div class="input-group mb-3">
                    <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-address-card"></i></span>
                    </div>
                        <input type="text" class="form-control" wire:model="direccion" disabled>
                    </div>
                </div>

                <div class="col-sm-6">
                    <label>Telefono</label>
                    <div class="input-group mb-3">
                    <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-phone "></i></span>
                    </div>
                        <input type="text" class="form-control" wire:model="telefono" disabled>
                    </div>
                </div>
            </div>

        </div>

        <div class="card-footer">
            <button type="buttom" class="btn btn-info" onclick="window.history.back()">Volver</button>                      
        </div>


        </div>

    </div>



</div>