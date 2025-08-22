<div>

    <form wire:submit="cedulado">
        <div class="card">
            <div class="card-header" style="background-color: #f4f4f4;">
                Datos de la Persona
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-2">
                        <div class="form-group">
                            <select class="form-control select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" wire:model.live="buscarNac" >
                                <option value = "">Seleccione Nacionalidad</option>
                                <option value="V">Venezolano</option>
                                <option value="E">Extranjero</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <!--<label>Introduzca la Cédula</label>-->
                        <div class="input-group mb-3">
                        <div class="input-group-prepend">
                        <!--<span class="input-group-text"><i class="fas fa-search"></i></span>-->
                        </div>
                            <input type="number" class="form-control" wire:model.live="buscarCed" placeholder="Introduzca la Cédula...">
                        </div>
                        <div>
                            @error('buscarCed') <span class="error" style="color: red;">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <button type="submit" class="btn btn-block btn-info" ><i class="fas fa-search"></i>  Buscar</button>
                    </div>
                </div>
                <div class="row">
                    @if (session('status'))
                    <p style="color: red;">{{ session('status') }}</p> 
                    @endif
                </div>
            </div>
        </div>
    </form>


    <div class="card card-info">
        <div class="card-header">
            <h3 class="card-title">Registrar Personas</h3>
        </div>

        <form  wire:submit="save" class="form-horizontal">

        <div class="card-body">

            <div class="row">
                <div class="col-sm-6">
                    <label>Nacionalidad</label>
                    <div class="input-group mb-3">
                    <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-address-card"></i></span>
                    </div>
                        <input type="text" class="form-control" wire:model.live="nacionalidad" onkeyup="this.value = this.value.toUpperCase();">
                    </div>
                    <div>
                        @error('nacionalidad') <span class="error" style="color: red;">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="col-sm-6">
                    <label>Cedula</label>
                    <div class="input-group mb-3">
                    <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-address-card "></i></span>
                    </div>
                        <input type="text" class="form-control" wire:model.live="cedula">
                    </div>
                    <div>
                        @error('cedula') <span class="error" style="color: red;">{{ $message }}</span> @enderror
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
                        <input type="text" class="form-control" wire:model.live="primer_apellido" onkeyup="this.value = this.value.toUpperCase();">
                    </div>
                    <div>
                        @error('primer_apellido') <span class="error" style="color: red;">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="col-sm-6">
                    <label>Segundo Apellido</label>
                    <div class="input-group mb-3">
                    <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    </div>
                        <input type="text" class="form-control" wire:model.live="segundo_apellido" onkeyup="this.value = this.value.toUpperCase();">
                    </div>
                    <div>
                        @error('segundo_apellido') <span class="error" style="color: red;">{{ $message }}</span> @enderror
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
                        <input type="text" class="form-control" wire:model.live="primer_nombre" onkeyup="this.value = this.value.toUpperCase();">
                    </div>
                    <div>
                        @error('primer_nombre') <span class="error" style="color: red;">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="col-sm-6">
                    <label>Segundo Nombre</label>
                    <div class="input-group mb-3">
                    <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    </div>
                        <input type="text" class="form-control" wire:model.live="segundo_nombre" onkeyup="this.value = this.value.toUpperCase();">
                    </div>
                    <div>
                        @error('segundo_nombre') <span class="error" style="color: red;">{{ $message }}</span> @enderror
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
                        <input type="text" class="form-control" wire:model="consejo_comunal" onkeyup="this.value = this.value.toUpperCase();">
                    </div>
                    <div>
                        @error('consejo_comunal') <span class="error" style="color: red;">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="col-sm-6">
                    <label>Clap</label>
                    <div class="input-group mb-3">
                    <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-users "></i></span>
                    </div>
                        <input type="text" class="form-control" wire:model="clap" onkeyup="this.value = this.value.toUpperCase();">
                    </div>
                    <div>
                        @error('clap') <span class="error" style="color: red;">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            
            
            <div class="row">

                <div class="col-sm-4">
                    <div class="form-group">
                        <label>Estado</label>
                        <select class="form-control select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" wire:model.live="estadoId">
                            <option  value="">Seleccione un Estado</option>
                            @foreach (\App\Models\Estado::all() as $estado)
                                <option value="{{ $estado->id }}">{{ $estado->estado }}</option>
                            @endforeach
                        </select>
                        @error('estadoId') <span class="error" style="color: red;">{{ $message }}</span> @enderror
                    </div>
                </div>


                <div class="col-sm-4">
                    <div class="form-group">
                        <label>Municipio</label>
                        <select class="form-control select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" wire:model.live="municipioId" wire:key="{{ $estadoId }}">
                            <option value="">Seleccione un Municipio</option>
                            @foreach (\App\Models\Municipio::where('id_estado', $estadoId)->get() as $municipio)
                                <option value="{{ $municipio->id }}">{{ $municipio->municipio }}</option>
                            @endforeach
                        </select>
                        @error('municipioId') <span class="error" style="color: red;">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="col-sm-4">
                    <div class="form-group">
                        <label>Parroquia</label>
                        <select class="form-control select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" wire:model.live="parroquiaId" wire:key="{{ $municipioId }}">
                            <option value="">Seleccione una Parroquia</option>
                            @foreach ($parroquias as $parroquia)
                            <option value="{{ $parroquia->id }}">{{ $parroquia->parroquia }}</option>
                            @endforeach
                            @foreach (\App\Models\Parroquia::where('id_municipio', $municipioId)->get() as $parroquia)
                                <option value="{{ $parroquia->id }}">{{ $parroquia->parroquia }}</option>
                            @endforeach
                        </select>
                        @error('parroquiaId') <span class="error" style="color: red;">{{ $message }}</span> @enderror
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
                        <input type="number" class="form-control" wire:model.live="carga_adultos">
                    </div>
                    <div>
                        @error('carga_adultos') <span class="error" style="color: red;">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="col-sm-6">
                    <label>Carga Familiares Menores</label>
                    <div class="input-group mb-3">
                    <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-users"></i></span>
                    </div>
                        <input type="number" class="form-control" wire:model.live="carga_menores">
                    </div>
                    <div>
                        @error('carga_menores') <span class="error" style="color: red;">{{ $message }}</span> @enderror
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
                        <input type="text" class="form-control" wire:model="direccion" onkeyup="this.value = this.value.toUpperCase();">
                    </div>
                    <div>
                        @error('direccion') <span class="error" style="color: red;">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="col-sm-6">
                    <label>Telefono</label>
                    <div class="input-group mb-3">
                    <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-phone "></i></span>
                    </div>
                        <input type="text" class="form-control" wire:model="telefono">
                    </div>
                    <div>
                        @error('telefono') <span class="error" style="color: red;">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-info">Guardar</button>                   
            <button class="btn btn-default float-right" wire:click="limpiarCampos()">Cancelar</button>
            
        </div>
        </form>

        </div>

    </div>



</div>
