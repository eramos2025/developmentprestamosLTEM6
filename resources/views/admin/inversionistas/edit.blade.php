@extends('adminlte::page')

@section('content_header')
    <h4>Editar Inversionista</h4>
@stop

@section('content')
<div class="row">
    <div class="col-md-10 offset-md-1">
        <div class="card card-outline card-success">
            <div class="card-header">
                <h3 class="card-title">Modificar Inversionista</h3>
            </div>

            <form action="{{ url('admin/inversionistas', $inversionista->id) }}" method="POST"  enctype="multipart/form-data">
                @csrf
                @method('PUT')


                <div class="card-body">
                    {{-- ====== NAV TABS ====== --}}
                    <ul class="nav nav-tabs" id="config-tabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="tab-datos-tab" data-toggle="tab" href="#tab-datos" role="tab" aria-controls="tab-datos" aria-selected="true">
                                <i class="fas fa-users-cog"></i> Datos Generales
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="tab-financiera-tab" data-toggle="tab" href="#tab-financiera" role="tab" aria-controls="tab-financiera" aria-selected="false">
                                <i class="fas fa-credit-card"></i> Información Financiera
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="tab-colaterales-tab" data-toggle="tab" href="#tab-colaterales" role="tab" aria-controls="tab-colaterales" aria-selected="false">
                                <i class="fas fa-user-friends"></i> Colaterales
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="tab-archivos-tab" data-toggle="tab" href="#tab-archivos" role="tab" aria-controls="tab-archivos" aria-selected="false">
                                <i class="fas fa-cloud-upload-alt"></i> Archivos Relacionados
                            </a>
                        </li>
                    </ul>

                    {{-- ====== CONTENIDO DE LAS PESTAÑAS ====== --}}
                    <div class="tab-content mt-3" id="config-tabs-content">

                        {{-- ===== TAB 1: DATOS GENERALES ===== --}}
                        <div class="tab-pane fade show active" id="tab-datos" role="tabpanel" aria-labelledby="tab-datos-tab">
                            
                            {{-- Número de Documento y Foto --}}
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="nro_documento">Nro de Documento</label><b> (*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                            </div>
                                            <input type="text" id="nro_documento" name="nro_documento" class="form-control" value="{{ $inversionista->nro_documento }}" placeholder="Ingresa Número de documento">
                                        </div>
                                        @error('nro_documento')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="nombre">Nombres</label><b> (*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                            </div>
                                            <input type="text" id="nombre" name="nombre" class="form-control" value="{{ $inversionista->nombre }}" placeholder="Ingresa Nombres">
                                        </div>
                                        @error('nombre')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="apellido">Apellidos</label><b> (*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                            </div>
                                            <input type="text" id="apellido" name="apellido" class="form-control" value="{{ $inversionista->apellido }}" placeholder="Ingresa Apellidos">
                                        </div>
                                        @error('apellido')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>


{{-- Teléfono y Teléfono de Referencia (2 columnas) --}}
<div class="row">

    {{-- Estado Civil --}}
    <div class="col-md-4">
                    <div class="form-group">
                        <label for="estado_civil">Estado Civil</label><b> (*)</b>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-place-of-worship"></i>
                            </div>
                <select name="estado_civil" id="estado_civil" class="form-control">
                    <option value="S" {{ $inversionista->estado_civil =='S' ? 'selected' : '' }}>Soltero</option> 
                    <option value="C" {{ $inversionista->estado_civil =='C' ? 'selected' : '' }}>Casado</option> 
                    <option value="V" {{ $inversionista->estado_civil =='V' ? 'selected' : '' }}>Viudo</option> 
                    <option value="D" {{ $inversionista->estado_civil =='D' ? 'selected' : '' }}>Divorciado</option> 
                    <option value="E" {{ $inversionista->estado_civil =='E' ? 'selected' : '' }}>Separado</option> 
                    <option value="U" {{ $inversionista->estado_civil =='U' ? 'selected' : '' }}>Unión de hecho</option> 
                </select>
                        </div> 
                        @error('estado_civil')
                            <small style="color:red"> {{ $message }} </small>
                        @enderror                               
                    </div>
    </div>    

    {{-- Teléfono --}}
    <div class="col-md-4">
        <div class="form-group">
            <label for="telefono">Teléfono</label><b> (*)</b>
            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-mobile-alt"></i></span>
                </div>
                <input type="number" id="telefono" name="telefono" class="form-control" value="{{ $inversionista->telefono }}"
                       placeholder="Ingresa Teléfono" >
            </div>
            @error('telefono')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>

    {{-- Teléfono de Referencia --}}
    <div class="col-md-4">
        <div class="form-group">
            <label for="telefono_ref">Teléfono de Referencia</label><b> (*)</b>
            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                </div>
                <input type="number" id="telefono_ref" name="telefono_ref" class="form-control" value="{{ $inversionista->telefono_ref }}"
                       placeholder="Ingresa Teléfono de Referencia" >
            </div>
            @error('telefono_ref')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>

</div>

                    {{-- Correo electrónico --}}
                    <div class="form-group">
                        <label for="email">Correo Electrónico</label><b> (*)</b>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            </div>
                            <input type="email" id="email" name="email" class="form-control" value="{{ $inversionista->email }}" placeholder="Ingresa tu correo">                                    
                        </div> 
                        @error('email')
                            <small style="color:red"> {{ $message }} </small>
                        @enderror                               
                    </div>

            {{-- Dirección --}}
        <div class="form-group">
            <label for="direccion">Dirección</label><b> (*)</b>
            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-street-view"></i></span>
                </div>
                <!--<input type="text" id="direccion" name="direccion" class="form-control" placeholder="Ingresa tu dirección">-->
                <textarea id="direccion" name="direccion" class="form-control" rows="2" placeholder="Ingresa tu dirección">{{ $inversionista->direccion }}</textarea>
            </div>
            @error('direccion')
                <small style="color:red"> {{ $message }} </small>
            @enderror
        </div>


    {{-- País y Departamento (2 columnas) --}}
    <div class="row">

        {{-- Departamento --}}
        <div class="col-md-4">
            <div class="form-group">
                <label for="departamento">Departamento</label><b> (*)</b>
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fas fa-map"></i></span>
                    </div>
                    <input type="text" id="departamento" name="departamento" class="form-control" value="{{ $inversionista->departamento }}" placeholder="Ingresa tu Departamento">
                </div>
                @error('departamento')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        {{-- Provincia --}}
        <div class="col-md-4">
            <div class="form-group">
                <label for="provincia">Provincia</label><b> (*)</b>
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fas fa-map-marked"></i></span>
                    </div>
                    <input type="text" id="provincia" name="provincia" class="form-control" value="{{ $inversionista->provincia }}" placeholder="Ingresa tu Provincia">
                </div>
                @error('provincia')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        {{-- Distrito --}}
        <div class="col-md-4">
            <div class="form-group">
                <label for="distrito">Distrito</label><b> (*)</b>
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                    </div>
                    <input type="text" id="distrito" name="distrito" class="form-control" value="{{ $inversionista->distrito }}" placeholder="Ingresa tu Distrito">
                </div>
                @error('distrito')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

    </div>

{{-- Ocupación e Ingreso Mensual (2 columnas) --}}
<div class="row">


     {{-- Ocupación / Profesión --}}
    <div class="col-md-6">
        <div class="form-group">
            <label for="ocupacion">Ocupación / Profesión</label><b> (*)</b>
            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-file-invoice-dollar"></i></span>
                </div>
                <input type="text" id="ocupacion" name="ocupacion"  class="form-control" value="{{ $inversionista->ocupacion }}"
                       placeholder="Ingrese Ocupación / Profesión" >
            </div>
            @error('ocupacion')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>    


    {{-- Ingreso Mensual --}}
    <div class="col-md-6">
        <div class="form-group">
            <label for="monto_inversion">Monto Aproximado de Inversión</label><b> (*)</b>
            <div class="input-group mb-3">
                <input type="text" id="monto_inversion" name="monto_inversion" class="form-control" value="{{ $inversionista->monto_inversion }}"
                placeholder="Ingresa un Monto Aproximado de Inversión" >
                <div class="input-group-append">
                    <span class="input-group-text">.00</span>
                </div>
            </div>
            @error('monto_inversion')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>


</div>

                    {{-- Comentarios --}}
                    <div class="form-group">
                        <label for="direccion">Comentarios</label><b> (*)</b>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-clipboard"></i></span>
                            </div>
                            <!--<input type="text" id="comentarios" name="comentarios" class="form-control" placeholder="Ingresa Comentarios">-->
                            <textarea id="comentarios" name="comentarios"  class="form-control" rows="2" placeholder="Ingresa Comentarios" >{{ $inversionista->comentarios }}</textarea>
                        </div>
                        @error('comentarios')
                            <small style="color:red"> {{ $message }} </small>
                        @enderror
                    </div>

                        </div>

                        {{-- ===== TAB 2: INFORMACIÓN FINANCIERA ===== --}}
                        <div class="tab-pane fade" id="tab-financiera" role="tabpanel" aria-labelledby="tab-financiera-tab">

                            {{-- ========== CUENTAS EXISTENTES ========== --}}
                            @if($inversionista->cuentas->count() > 0)
                            <div class="card card-warning mb-4">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-edit"></i> Cuentas Bancarias Registradas - Editar
                                    </h3>
                                    <span class="badge badge-light float-right">{{ $inversionista->cuentas->count() }}</span>
                                </div>
                                <div class="card-body">
                                    @foreach($inversionista->cuentas as $index => $cuenta)
                                    <div class="cuenta-existente mb-4" id="cuenta-existente-{{ $cuenta->id }}">
                                        <div class="card">
                                            <div class="card-header bg-light">
                                                <h5 class="mb-0 d-flex justify-content-between align-items-center">
                                                    <span>
                                                        <i class="fas fa-credit-card"></i> Cuenta #{{ $index + 1 }}
                                                        <small class="text-muted ml-2">
                                                            <i class="far fa-clock"></i> 
                                                            {{ $cuenta->created_at->format('d/m/Y') }}
                                                        </small>
                                                    </span>
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" 
                                                               class="custom-control-input cuenta-eliminar-check" 
                                                               name="cuentas_eliminar[]" 
                                                               value="{{ $cuenta->id }}" 
                                                               id="eliminar_cuenta_{{ $cuenta->id }}"
                                                               onchange="marcarCuentaEliminacion(this, 'cuenta-existente-{{ $cuenta->id }}')">
                                                        <label class="custom-control-label text-danger" style="font-size:16px;"
                                                               for="eliminar_cuenta_{{ $cuenta->id }}">
                                                            <i class="fas fa-trash"></i> Eliminar
                                                        </label>
                                                    </div>
                                                </h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    {{-- Campo oculto para el ID de la cuenta --}}
                                                    <input type="hidden" name="cuentas_existentes_id[]" value="{{ $cuenta->id }}">
                                                    
                                                    {{-- Banco --}}
                                                    <div class="col-md-3">
                                                        <label>Banco <b>(*)</b></label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text"><i class="fas fa-university"></i></span>
                                                            </div>
                                                            <input type="text" 
                                                                   name="cuentas_existentes_banco[]" 
                                                                   class="form-control banco-nombre-input-existente"
                                                                   placeholder="BCP, INTERBANK..."
                                                                   maxlength="50"
                                                                   value="{{ $cuenta->banco_nombre }}"
                                                                   style="text-transform: uppercase;">
                                                        </div>
                                                    </div>

                                                    {{-- Número de Cuenta --}}
                                                    <div class="col-md-9">
                                                        <label>Número de Cuenta / CCI <b>(*)</b></label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text"><i class="fas fa-file-invoice-dollar"></i></span>
                                                            </div>
                                                            <input type="text" 
                                                                   name="cuentas_existentes_numero[]" 
                                                                   class="form-control nro-cuenta-input-existente"
                                                                   placeholder="Ej: 1234567890123456 o CCI (20 dígitos)"
                                                                   maxlength="25"
                                                                   value="{{ $cuenta->nro_cuenta }}"
                                                                   data-cuenta-id="{{ $cuenta->id }}"
                                                                   oninput="validarYDetectarBancoExistente(this)">
                                                            <div class="input-group-append">
                                                                <button type="button" 
                                                                        class="btn btn-info btn-identificar" 
                                                                        onclick="identificarBancoPorCCIExistente(this)"
                                                                        title="Identificar banco por CCI">
                                                                    <i class="fas fa-search"></i> Identificar Banco
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- Mensaje de banco detectado --}}
                                                <div class="banco-info-detected-existente alert alert-success mt-3" style="display: none;">
                                                    <i class="fas fa-check-circle"></i> 
                                                    <strong>Banco detectado:</strong> <span class="banco-nombre-detectado-existente"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                <div class="card-footer">
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle"></i> 
                                        Puedes editar los datos de las cuentas o marcarlas para eliminar
                                    </small>
                                </div>
                            </div>
                            @else
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> No hay cuentas bancarias registradas
                            </div>
                            @endif

                            {{-- ========== AGREGAR NUEVAS CUENTAS ========== --}}
                            <div class="card card-success">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-plus-circle"></i> Agregar Nuevas Cuentas Bancarias
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <div id="cuentas-container"></div>

                                    <button type="button" class="btn btn-primary btn-sm" onclick="agregarCuenta()">
                                        <i class="fas fa-plus"></i> Agregar cuenta adicional
                                    </button>

                                    <small class="text-muted d-block mt-2">
                                        <i class="fas fa-info-circle"></i> 
                                        Puedes ingresar un CCI de 20 dígitos para identificar automáticamente el banco
                                    </small>
                                </div>
                            </div>

                        </div>

        {{-- ===== TAB 3: COLATERALES ===== --}}
        <div class="tab-pane fade" id="tab-colaterales" role="tabpanel" aria-labelledby="tab-colaterales-tab">
            
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> 
                <strong>Información de Colaterales:</strong> Edite o agregue personas que pueden ser contactadas como referencias del inversionista.
            </div>

            {{-- ========== COLATERALES EXISTENTES ========== --}}
            @if($inversionista->colaterales && $inversionista->colaterales->count() > 0)
            <div class="card card-secondary mb-4">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-friends"></i> Colaterales Existentes
                    </h3>
                </div>
                <div class="card-body">
                    @foreach($inversionista->colaterales as $index => $colateral)
                        <div class="form-group colateral-existente mb-4" id="colateral-existente-{{ $colateral->id }}">
                            <div class="card border-light">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0 d-flex justify-content-between align-items-center">
                                        <span>
                                            <i class="fas fa-user-friends"></i> Colateral #{{ $index + 1 }}
                                        </span>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" 
                                                    class="custom-control-input" 
                                                    id="eliminar-colateral-{{ $colateral->id }}"
                                                    name="colaterales_eliminar[]" 
                                                    value="{{ $colateral->id }}"
                                                    onchange="marcarColateralEliminacion(this, 'colateral-existente-{{ $colateral->id }}')">
                                            <label class="custom-control-label text-danger" style="font-size:16px;"
                                                   for="eliminar-colateral-{{ $colateral->id }}">
                                                <i class="fas fa-trash"></i> Eliminar
                                            </label>
                                        </div>
                                    </h5>
                                </div>
                                <div class="card-body">
                                    {{-- Campos ocultos para identificar el colateral --}}
                                    <input type="hidden" name="colaterales_existentes_id[]" value="{{ $colateral->id }}">

                                    {{-- Fila 1: Nombres y Apellidos --}}
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label>Nombres <b>(*)</b></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                </div>
                                                <input type="text" 
                                                        name="colaterales_existentes_nombres[]" 
                                                        class="form-control"
                                                        value="{{ $colateral->nombres }}"
                                                        placeholder="Nombres"
                                                        maxlength="100">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <label>Apellidos</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                </div>
                                                <input type="text" 
                                                        name="colaterales_existentes_apellidos[]" 
                                                        class="form-control"
                                                        value="{{ $colateral->apellidos }}"
                                                        placeholder="Apellidos"
                                                        maxlength="100">
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Fila 2: Email y Teléfono --}}
                                    <div class="row mt-2">
                                        <div class="col-md-6">
                                            <label>Email</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                                </div>
                                                <input type="email" 
                                                        name="colaterales_existentes_email[]" 
                                                        class="form-control"
                                                        value="{{ $colateral->email }}"
                                                        placeholder="correo@ejemplo.com"
                                                        maxlength="150">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <label>Teléfono</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                                </div>
                                                <input type="text" 
                                                        name="colaterales_existentes_telefono[]" 
                                                        class="form-control"
                                                        value="{{ $colateral->telefono }}"
                                                        placeholder="999999999"
                                                        maxlength="15"
                                                        oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Fila 3: Relación --}}
                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <label>Relación <b>(*)</b></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-link"></i></span>
                                                </div>
                                                <input type="text" 
                                                        name="colaterales_existentes_relacion[]" 
                                                        class="form-control"
                                                        value="{{ $colateral->relacion }}"
                                                        placeholder="Ej: Familiar, Amigo, Socio..."
                                                        maxlength="50">
                                            </div>
                                        </div>
                                    </div>

                                    <small class="text-muted d-block mt-2">
                                        <i class="fas fa-calendar"></i> 
                                        Registrado: {{ $colateral->created_at->format('d/m/Y H:i') }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @else
            <div class="alert alert-warning text-center">
                <i class="fas fa-exclamation-triangle"></i>
                No hay colaterales registrados actualmente
            </div>
            @endif

            {{-- ========== AGREGAR NUEVOS COLATERALES ========== --}}
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-plus-circle"></i> Agregar Nuevos Colaterales
                    </h3>
                </div>
                <div class="card-body">
                    <div id="colaterales-container"></div>

                    <button type="button" class="btn btn-primary btn-sm" onclick="agregarColateral()">
                        <i class="fas fa-plus"></i> Agregar nuevo colateral
                    </button>

                    <small class="text-muted d-block mt-2">
                        <i class="fas fa-info-circle"></i> 
                        Máximo 10 colaterales en total
                    </small>
                </div>
            </div>

        </div>                        



                        {{-- ===== TAB 2: ARCHIVOS RELACIONADOS ===== --}}
                        <div class="tab-pane fade" id="tab-archivos" role="tabpanel" aria-labelledby="tab-archivos-tab">

                            <div class="form-group">
                                <label for="archivos">Archivos Relacionados</label>
                                
                            
                            {{-- ========== ARCHIVOS EXISTENTES ========== --}}
                            @if($inversionista->archivos->count() > 0)
                            <div class="card card-warning mb-4">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-folder-open"></i> Archivos Actuales
                                    </h3>
                                    <span class="badge badge-light float-right">{{ $inversionista->archivos->count() }}</span>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        @foreach($inversionista->archivos as $archivo)
                                        <div class="col-md-3 col-sm-6 mb-3" id="archivo-card-{{ $archivo->id }}">
                                            <div class="card archivo-card">
                                                @php
                                                    $extension = pathinfo($archivo->nombre, PATHINFO_EXTENSION);
                                                    $esImagen = in_array(strtolower($extension), ['jpg', 'jpeg', 'png']);
                                                @endphp

                                                @if($esImagen)
                                                    <img src="{{ Storage::url($archivo->ruta) }}" 
                                                         class="card-img-top" 
                                                         style="height: 120px; object-fit: cover;"
                                                         alt="{{ $archivo->nombre }}">
                                                @else
                                                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                                                         style="height: 120px;">
                                                        <i class="fas fa-file-pdf fa-3x text-danger"></i>
                                                    </div>
                                                @endif

                                                <div class="card-body p-2">
                                                    <p class="card-text text-truncate mb-2" 
                                                       style="font-size: 0.8rem;" 
                                                       title="{{ $archivo->nombre }}">
                                                        {{ $archivo->nombre }}
                                                    </p>
                                                    
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" 
                                                               class="custom-control-input archivo-eliminar-check" 
                                                               name="archivos_eliminar[]" 
                                                               value="{{ $archivo->id }}" 
                                                               id="eliminar_archivo_{{ $archivo->id }}"
                                                               onchange="marcarArchivoEliminacion(this, 'archivo-card-{{ $archivo->id }}')">
                                                        <label class="custom-control-label text-danger" 
                                                               for="eliminar_archivo_{{ $archivo->id }}">
                                                            <small><i class="fas fa-trash"></i> Eliminar</small>
                                                        </label>
                                                    </div>

                                                    <a href="{{ Storage::url($archivo->ruta) }}" 
                                                       target="_blank" 
                                                       class="btn btn-info btn-xs btn-block mt-2">
                                                        <i class="fas fa-eye"></i> Ver
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            @else
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> No hay archivos adjuntos
                            </div>
                            @endif

                            {{-- ========== AGREGAR NUEVOS ARCHIVOS ========== --}}
                            <div class="card card-primary">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-cloud-upload-alt"></i> Agregar Nuevos Archivos
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <div class="text-center p-4 border rounded" 
                                         style="background: #f8f9fa; cursor: pointer;"
                                         onclick="document.getElementById('archivos').click()">
                                        <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-2"></i>
                                        <p class="mb-0">Haz clic aquí para seleccionar archivos</p>
                                        <small class="text-muted">JPG, PNG, PDF (máx. 5MB cada uno)</small>
                                    </div>
                                    
                                    <input type="file" 
                                           class="d-none" 
                                           id="archivos" 
                                           name="archivos[]" 
                                           multiple
                                           accept=".jpg,.jpeg,.png,.pdf"
                                           onchange="mostrarArchivosConPreview(this)">
                                    
                                    <div id="preview-archivos" class="row mt-3"></div>
                                </div>
                            </div>


                        </div>

                    </div> {{-- /tab-content --}}
                </div> {{-- /card-body --}}

                <div class="card-footer text-center">
                    <button type="submit" class="btn btn-success">Modificar</button>
                    <a href="{{ url('/admin/inversionistas') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@stop


@push('css')
<style>
.card {
    transition: transform 0.2s;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}


/* Estilo para cuentas existentes marcadas para eliminar */
.cuenta-marcada-eliminar {
    opacity: 0.5;
}

.cuenta-marcada-eliminar .card {
    border: 2px solid #dc3545 !important;
    background-color: #ffebee !important;
}

.cuenta-marcada-eliminar input {
    text-decoration: line-through;
    background-color: #ffebee !important;
}

/* Estilo para filas/cards marcados para eliminar */
.fila-eliminar {
    background-color: #ffebee !important;
    opacity: 0.6;
}

.archivo-card.marcado-eliminar {
    border: 2px solid #dc3545;
    background-color: #ffebee;
    opacity: 0.7;
}

.btn-xs {
    padding: 0.125rem 0.25rem;
    font-size: 0.75rem;
}

/* Estilos para colaterales */
.marcado-eliminar {
    opacity: 0.5;
    background-color: #ffe0e0 !important;
    border: 2px dashed #dc3545 !important;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

</style>
@endpush

@push('js')
<script>

/* ============================================================
   GESTIÓN DE CUENTAS ADICIONALES CON BANCO
   ============================================================ */

let contadorCuentas = 0;

// Códigos de bancos para identificación por CCI
const codigosBancos = {
    '002': 'BCP',
    '003': 'INTERBANK',
    '007': 'CITIBANK',
    '009': 'SCOTIABANK',
    '011': 'BBVA',
    '018': 'NACION',
    '023': 'BANCOM',
    '060': 'ICBC',
    '063': 'BCI',
    '033': 'PICHINCHA',
    '058': 'ALFIN',
    '037': 'SANTANDER',
    '038': 'BANBIF',
    '055': 'RIPLEY',
    '091': 'COMPARTAMOS',
    '049': 'MIBANCO',
    '053': 'GNB',
    '054': 'FALABELLA',
    '056': 'SANTANDER CONS.'
};

// Crear campo para nueva cuenta
function crearCampoCuenta() {
    contadorCuentas++;
    const div = document.createElement('div');
    div.className = 'form-group cuenta-item mb-4';
    div.innerHTML = `
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0 d-flex justify-content-between align-items-center">
                    <span>
                        <i class="fas fa-credit-card"></i> Nueva Cuenta Adicional #${contadorCuentas}
                    </span>
                    <button type="button" 
                            class="btn btn-danger btn-sm" 
                            onclick="eliminarCuenta(this)">
                        <i class="fas fa-trash"></i> Eliminar
                    </button>
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <label>Banco <b>(*)</b></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-university"></i></span>
                            </div>
                            <input type="text" 
                                   name="banco_nombre[]" 
                                   class="form-control banco-nombre-input"
                                   placeholder="BCP, INTERBANK..."
                                   maxlength="50"
                                   style="text-transform: uppercase;">
                        </div>
                    </div>

                    <div class="col-md-9">
                        <label>Número de Cuenta / CCI <b>(*)</b></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file-invoice-dollar"></i></span>
                            </div>
                            <input type="text" 
                                   name="nro_cuenta[]" 
                                   class="form-control nro-cuenta-input"
                                   placeholder="Ej: 1234567890123456 o CCI (20 dígitos)"
                                   maxlength="25"
                                   oninput="validarYDetectarBanco(this)">
                            <div class="input-group-append">
                                <button type="button" 
                                        class="btn btn-info btn-identificar" 
                                        onclick="identificarBancoPorCCI(this)"
                                        title="Identificar banco por CCI">
                                    <i class="fas fa-search"></i> Identificar Banco
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="banco-info-detected alert alert-success mt-3" style="display: none;">
                    <i class="fas fa-check-circle"></i> 
                    <strong>Banco detectado:</strong> <span class="banco-nombre-detectado"></span>
                </div>
            </div>
        </div>
    `;
    return div;
}

// Agregar nueva cuenta
function agregarCuenta() {
    const contenedor = document.getElementById('cuentas-container');
    const total = contenedor.querySelectorAll('.cuenta-item').length;
    
    if (total >= 10) {
        Swal.fire({
            icon: 'warning',
            title: 'Límite alcanzado',
            text: 'Máximo 10 cuentas adicionales permitidas',
        });
        return;
    }
    
    contenedor.appendChild(crearCampoCuenta());
}

// Eliminar campo de cuenta nueva
function eliminarCuenta(boton) {
    const item = boton.closest('.cuenta-item');
    if (item) {
        item.remove();
        renumerarCuentas();
    }
}

// Renumerar etiquetas
function renumerarCuentas() {
    const cuentas = document.querySelectorAll('.cuenta-item');
    cuentas.forEach((cuenta, index) => {
        const label = cuenta.querySelector('label');
        if (label) {
            label.textContent = `Nueva Cuenta Adicional #${index + 1}`;
        }
    });
    contadorCuentas = cuentas.length;
}

// Validar y detectar banco automáticamente
function validarYDetectarBanco(input) {
    // Solo permitir números
    input.value = input.value.replace(/\D/g, '');
    
    const valor = input.value;
    const cuentaItem = input.closest('.cuenta-item');
    const bancoInput = cuentaItem.querySelector('.banco-nombre-input');
    const infoDetected = cuentaItem.querySelector('.banco-info-detected');
    
    // Si tiene 20 dígitos (CCI), intentar identificar banco
    if (valor.length === 20) {
        const codigoBanco = valor.substring(0, 3);
        
        if (codigosBancos[codigoBanco]) {
            const nombreBanco = codigosBancos[codigoBanco];
            
            // Autocompletar el campo de banco
            bancoInput.value = nombreBanco;
            
            // Mostrar mensaje de banco detectado
            if (infoDetected) {
                const nombreSpan = infoDetected.querySelector('.banco-nombre-detectado');
                nombreSpan.textContent = nombreBanco;
                infoDetected.style.display = 'block';
                
                // Ocultar mensaje después de 3 segundos
                setTimeout(() => {
                    infoDetected.style.display = 'none';
                }, 3000);
            }
        }
    } else {
        // Ocultar mensaje si no es CCI completo
        if (infoDetected) {
            infoDetected.style.display = 'none';
        }
    }
}

// Validar y detectar banco automáticamente en CUENTAS EXISTENTES
function validarYDetectarBancoExistente(input) {
    // Solo permitir números
    input.value = input.value.replace(/\D/g, '');
    
    const valor = input.value;
    const cuentaDiv = input.closest('.cuenta-existente');
    const bancoInput = cuentaDiv.querySelector('.banco-nombre-input-existente');
    const infoDetected = cuentaDiv.querySelector('.banco-info-detected-existente');
    
    // Si tiene 20 dígitos (CCI), intentar identificar banco
    if (valor.length === 20) {
        const codigoBanco = valor.substring(0, 3);
        
        if (codigosBancos[codigoBanco]) {
            const nombreBanco = codigosBancos[codigoBanco];
            
            // Autocompletar el campo de banco
            bancoInput.value = nombreBanco;
            
            // Mostrar mensaje de banco detectado
            if (infoDetected) {
                const nombreSpan = infoDetected.querySelector('.banco-nombre-detectado-existente');
                nombreSpan.textContent = nombreBanco;
                infoDetected.style.display = 'block';
                
                // Ocultar mensaje después de 3 segundos
                setTimeout(() => {
                    infoDetected.style.display = 'none';
                }, 3000);
            }
        }
    } else {
        // Ocultar mensaje si no es CCI completo
        if (infoDetected) {
            infoDetected.style.display = 'none';
        }
    }
}

// Identificar banco por CCI al hacer clic en el botón
function identificarBancoPorCCI(button) {
    const cuentaItem = button.closest('.cuenta-item');
    const input = cuentaItem.querySelector('.nro-cuenta-input');
    const bancoInput = cuentaItem.querySelector('.banco-nombre-input');
    const valor = input.value.trim();
    
    if (!valor) {
        Swal.fire({
            icon: 'warning',
            title: 'Campo vacío',
            text: 'Ingrese un número de cuenta o CCI',
        });
        return;
    }
    
    if (valor.length !== 20) {
        Swal.fire({
            icon: 'info',
            title: 'CCI requerido',
            text: 'Para identificación automática, ingrese un CCI de 20 dígitos',
        });
        return;
    }
    
    const codigoBanco = valor.substring(0, 3);
    
    if (codigosBancos[codigoBanco]) {
        const nombreBanco = codigosBancos[codigoBanco];
        
        // Autocompletar el campo de banco
        bancoInput.value = nombreBanco;
        
        Swal.fire({
            icon: 'success',
            title: 'Banco identificado',
            text: nombreBanco,
            timer: 2000,
            showConfirmButton: false
        });
    } else {
        Swal.fire({
            icon: 'error',
            title: 'No identificado',
            text: 'No se pudo identificar el banco con el código: ' + codigoBanco,
        });
    }
}

// Identificar banco por CCI al hacer clic en el botón - CUENTAS EXISTENTES
function identificarBancoPorCCIExistente(button) {
    const cuentaDiv = button.closest('.cuenta-existente');
    const input = cuentaDiv.querySelector('.nro-cuenta-input-existente');
    const bancoInput = cuentaDiv.querySelector('.banco-nombre-input-existente');
    const valor = input.value.trim();
    
    if (!valor) {
        Swal.fire({
            icon: 'warning',
            title: 'Campo vacío',
            text: 'Ingrese un número de cuenta o CCI',
        });
        return;
    }
    
    if (valor.length !== 20) {
        Swal.fire({
            icon: 'info',
            title: 'CCI requerido',
            text: 'Para identificación automática, ingrese un CCI de 20 dígitos',
        });
        return;
    }
    
    const codigoBanco = valor.substring(0, 3);
    
    if (codigosBancos[codigoBanco]) {
        const nombreBanco = codigosBancos[codigoBanco];
        
        // Autocompletar el campo de banco
        bancoInput.value = nombreBanco;
        
        Swal.fire({
            icon: 'success',
            title: 'Banco identificado',
            text: nombreBanco,
            timer: 2000,
            showConfirmButton: false
        });
    } else {
        Swal.fire({
            icon: 'error',
            title: 'No identificado',
            text: 'No se pudo identificar el banco con el código: ' + codigoBanco,
        });
    }
}

// Marcar cuenta existente para eliminación
function marcarCuentaEliminacion(checkbox, cuentaId) {
    const cuentaDiv = document.getElementById(cuentaId);
    if (checkbox.checked) {
        cuentaDiv.classList.add('cuenta-marcada-eliminar');
        // Deshabilitar inputs cuando está marcada para eliminar
        const inputs = cuentaDiv.querySelectorAll('input[type="text"]');
        inputs.forEach(input => {
            input.disabled = true;
        });
    } else {
        cuentaDiv.classList.remove('cuenta-marcada-eliminar');
        // Habilitar inputs cuando se desmarca
        const inputs = cuentaDiv.querySelectorAll('input[type="text"]');
        inputs.forEach(input => {
            input.disabled = false;
        });
    }
}

// Marcar archivo para eliminación
function marcarArchivoEliminacion(checkbox, cardId) {
    const card = document.getElementById(cardId);
    const cardElement = card.querySelector('.card');
    if (checkbox.checked) {
        cardElement.classList.add('marcado-eliminar');
    } else {
        cardElement.classList.remove('marcado-eliminar');
    }
}

// Limpiar campos vacíos antes de enviar
function limpiarCamposVacios() {
    const inputs = document.querySelectorAll('input[name="nro_cuenta[]"]');
    inputs.forEach(input => {
        if (input.value.trim() === '') {
            const item = input.closest('.cuenta-item');
            if (item) item.remove();
        }
    });
}


/* ============================================================
   GESTIÓN DE COLATERALES
   ============================================================ */

const MAX_COLATERALES = 10;
let contadorColaterales = 0;

function agregarColateral() {
    const container = document.getElementById('colaterales-container');
    const colateralesExistentes = document.querySelectorAll('.colateral-existente').length;
    const colateralesNuevos = container.querySelectorAll('.colateral-item').length;
    const totalColaterales = colateralesExistentes + colateralesNuevos;
    
    if (totalColaterales >= MAX_COLATERALES) {
        Swal.fire({
            icon: 'warning',
            title: 'Límite alcanzado',
            text: `Solo puedes tener hasta ${MAX_COLATERALES} colaterales en total.`,
            confirmButtonColor: '#3085d6'
        });
        return;
    }
    
    contadorColaterales++;
    
    const nuevoColateral = document.createElement('div');
    nuevoColateral.classList.add('form-group', 'colateral-item', 'mb-4');
    nuevoColateral.setAttribute('data-colateral-index', contadorColaterales);
    nuevoColateral.style.animation = 'slideIn 0.3s ease-out';
    
    nuevoColateral.innerHTML = `
        <div class="card border-success">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0 d-flex justify-content-between align-items-center">
                    <span>
                        <i class="fas fa-user-plus"></i> Nuevo Colateral #<span class="colateral-numero">${contadorColaterales}</span>
                    </span>
                    <button type="button" 
                            class="btn btn-danger btn-sm" 
                            onclick="eliminarColateralNuevo(this)">
                        <i class="fas fa-trash"></i> Eliminar
                    </button>
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <label>Nombres <b>(*)</b></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <input type="text" 
                                   name="colateral_nombres[]" 
                                   class="form-control"
                                   placeholder="Nombres"
                                   maxlength="100"
                                   data-colateral-index="${contadorColaterales}">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label>Apellidos</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <input type="text" 
                                   name="colateral_apellidos[]" 
                                   class="form-control"
                                   placeholder="Apellidos"
                                   maxlength="100"
                                   data-colateral-index="${contadorColaterales}">
                        </div>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-6">
                        <label>Email</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            </div>
                            <input type="email" 
                                   name="colateral_email[]" 
                                   class="form-control"
                                   placeholder="correo@ejemplo.com"
                                   maxlength="150"
                                   data-colateral-index="${contadorColaterales}">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label>Teléfono</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                            </div>
                            <input type="text" 
                                   name="colateral_telefono[]" 
                                   class="form-control"
                                   placeholder="999999999"
                                   maxlength="15"
                                   data-colateral-index="${contadorColaterales}"
                                   oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                        </div>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-12">
                        <label>Relación <b>(*)</b></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-link"></i></span>
                            </div>
                            <input type="text" 
                                   name="colateral_relacion[]" 
                                   class="form-control"
                                   placeholder="Ej: Familiar, Amigo, Socio..."
                                   maxlength="50"
                                   data-colateral-index="${contadorColaterales}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    container.appendChild(nuevoColateral);
    
    actualizarNumeracionColaterales();
}

function eliminarColateralNuevo(btn) {
    Swal.fire({
        title: '¿Eliminar este colateral?',
        text: 'Esta acción no se puede deshacer',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            const colateralItem = btn.closest('.colateral-item');
            
            colateralItem.style.transition = 'opacity 0.3s';
            colateralItem.style.opacity = '0';
            
            setTimeout(() => {
                colateralItem.remove();
                actualizarNumeracionColaterales();
            }, 300);
        }
    });
}

function marcarColateralEliminacion(checkbox, cardId) {
    const card = document.getElementById(cardId);
    const cardElement = card.querySelector('.card');
    const inputs = card.querySelectorAll('input[type="text"], input[type="email"]');
    
    if (checkbox.checked) {
        cardElement.classList.add('marcado-eliminar');
        inputs.forEach(input => input.disabled = true);
    } else {
        cardElement.classList.remove('marcado-eliminar');
        inputs.forEach(input => input.disabled = false);
    }
}

function actualizarNumeracionColaterales() {
    const colateralesNuevos = document.querySelectorAll('#colaterales-container .colateral-item');
    colateralesNuevos.forEach((colateral, index) => {
        const numeroSpan = colateral.querySelector('.colateral-numero');
        if (numeroSpan) {
            numeroSpan.textContent = index + 1;
        }
    });
}



/* ============================================================
   FUNCIONES PARA MANEJAR CARGA DE ARCHIVOS
   ============================================================ */

function mostrarArchivosConPreview(input) {
    const preview = document.getElementById('preview-archivos');
    const files = input.files;
    
    if (files.length === 0) {
        preview.innerHTML = '';
        return;
    }
    
    preview.innerHTML = '';
    
    for (let i = 0; i < files.length; i++) {
        const file = files[i];
        const size = (file.size / 1024 / 1024).toFixed(2);
        
        const col = document.createElement('div');
        col.className = 'col-md-2 col-sm-4 col-6 mb-3';
        
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                col.innerHTML = `
                    <div class="card">
                        <img src="${e.target.result}" class="card-img-top" style="height: 100px; object-fit: cover;">
                        <div class="card-body p-2">
                            <p class="mb-1 small text-truncate" style="font-size: 0.75rem;" title="${file.name}">${file.name}</p>
                            <p class="mb-0 text-muted" style="font-size: 0.7rem;">${size} MB</p>
                        </div>
                    </div>
                `;
            };
            reader.readAsDataURL(file);
        } else {
            const icon = file.type === 'application/pdf' ? 'fa-file-pdf text-danger' : 'fa-file text-secondary';
            col.innerHTML = `
                <div class="card">
                    <div class="card-body text-center p-2">
                        <i class="fas ${icon}" style="font-size: 2.5rem;"></i>
                        <p class="mb-1 small text-truncate mt-2" style="font-size: 0.75rem;" title="${file.name}">${file.name}</p>
                        <p class="mb-0 text-muted" style="font-size: 0.7rem;">${size} MB</p>
                    </div>
                </div>
            `;
        }
        
        preview.appendChild(col);
    }
}

/* ============================================================
   VALIDACIONES Y CONFIRMACIONES
   ============================================================ */

// Confirmar antes de enviar si hay elementos marcados para eliminar
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            // Limpiar campos vacíos de cuentas nuevas
            limpiarCamposVacios();
            
            // Contar elementos a eliminar
            const cuentasEliminar = document.querySelectorAll('input[name="cuentas_eliminar[]"]:checked').length;
            const archivosEliminar = document.querySelectorAll('input[name="archivos_eliminar[]"]:checked').length;
            
            if (cuentasEliminar > 0 || archivosEliminar > 0) {
                e.preventDefault();
                
                let mensaje = '¿Estás seguro de guardar los cambios?\n\n';
                if (cuentasEliminar > 0) {
                    mensaje += `- Se eliminarán ${cuentasEliminar} cuenta(s)\n`;
                }
                if (archivosEliminar > 0) {
                    mensaje += `- Se eliminarán ${archivosEliminar} archivo(s)\n`;
                }
                
                Swal.fire({
                    title: '¿Confirmar cambios?',
                    html: mensaje.replace(/\n/g, '<br>'),
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Sí, guardar cambios',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            }
        });
    }
});
</script>
@endpush