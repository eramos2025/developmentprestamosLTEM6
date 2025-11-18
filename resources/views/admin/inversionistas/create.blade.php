@extends('adminlte::page')

@section('content_header')
    <h4>Nuevo Inversionista</h4>
@stop

@section('content')
<div class="row">
    <div class="col-md-10 offset-md-1">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Ingrese nuevo Inversionista</h3>
            </div>

            <form action="{{ url('admin/inversionistas/create') }}" method="POST" enctype="multipart/form-data">
                @csrf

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
                                            <input type="text" id="nro_documento" name="nro_documento" class="form-control" placeholder="Ingresa Número de documento">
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
                                            <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Ingresa Nombres">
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
                                            <input type="text" id="apellido" name="apellido" class="form-control" placeholder="Ingresa Apellidos">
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
                    <option value="">Seleccione...</option>
                    <option value="S">Soltero</option> 
                    <option value="C">Casado</option>
                    <option value="V">Viudo</option>
                    <option value="D">Divorciado</option>
                    <option value="E">Separado</option>
                    <option value="U">Unión de hecho</option>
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
                <input type="number" id="telefono" name="telefono" class="form-control"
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
                <input type="number" id="telefono_ref" name="telefono_ref" class="form-control"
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
                            <input type="email" id="email" name="email" class="form-control" placeholder="Ingresa tu correo">                                    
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
                <textarea id="direccion" name="direccion" class="form-control" rows="2" placeholder="Ingresa tu dirección"></textarea>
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
                    <input type="text" id="departamento" name="departamento" class="form-control" placeholder="Ingresa tu Departamento">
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
                    <input type="text" id="provincia" name="provincia" class="form-control" placeholder="Ingresa tu Provincia">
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
                    <input type="text" id="distrito" name="distrito" class="form-control" placeholder="Ingresa tu Distrito">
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
                <input type="text" id="ocupacion" name="ocupacion" class="form-control"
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
                <input type="text" id="monto_inversion" name="monto_inversion" class="form-control"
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
                            <textarea id="comentarios" name="comentarios"  class="form-control" rows="2" placeholder="Ingresa Comentarios" ></textarea>
                        </div>
                        @error('comentarios')
                            <small style="color:red"> {{ $message }} </small>
                        @enderror
                    </div>

                        </div>

                        {{-- ===== TAB 2: INFORMACIÓN FINANCIERA ===== --}}
                        <div class="tab-pane fade" id="tab-financiera" role="tabpanel" aria-labelledby="tab-financiera-tab">

    {{-- Contenedor de Cuentas Adicionales --}}
    <div id="cuentas-container">
        <div class="form-group cuenta-item mb-4" data-cuenta-index="0">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0 d-flex justify-content-between align-items-center">
                        <span>
                            <i class="fas fa-credit-card"></i> Cuenta Adicional #<span class="cuenta-numero">1</span>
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
                        {{-- Banco de Procedencia --}}
                        <div class="col-md-3">
                            <label>Banco <b>(*)</b></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-university"></i></span>
                                </div>
                                <input type="text" 
                                       name="banco_nombre[]" 
                                       class="form-control banco-nombre-input @error('banco_nombre.0') is-invalid @enderror"
                                       placeholder="BCP, INTERBANK..."
                                       maxlength="50"
                                       value="{{ old('banco_nombre.0') }}"
                                       data-cuenta-index="0"
                                       style="text-transform: uppercase;">
                            </div>
                            @error('banco_nombre.0')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Número de Cuenta --}}
                        <div class="col-md-9">
                            <label>Número de Cuenta / CCI <b>(*)</b></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-file-invoice-dollar"></i></span>
                                </div>
                                <input type="text" 
                                       name="nro_cuenta[]" 
                                       class="form-control nro-cuenta-input @error('nro_cuenta.0') is-invalid @enderror"
                                       placeholder="Ej: 1234567890123456 o CCI (20 dígitos)"
                                       maxlength="25"
                                       value="{{ old('nro_cuenta.0') }}"
                                       data-cuenta-index="0"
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
                            @error('nro_cuenta.0')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    {{-- Información del banco detectado --}}
                    <div class="banco-info-detected alert alert-success mt-3" style="display: none;">
                        <i class="fas fa-check-circle"></i> 
                        <strong>Banco detectado:</strong> <span class="banco-nombre-detectado"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <button type="button" class="btn btn-primary btn-sm" onclick="agregarCuenta()">
        <i class="fas fa-plus"></i> Agregar cuenta adicional
    </button>

                        </div>

                        {{-- ===== TAB 3: COLATERALES ===== --}}
                        <div class="tab-pane fade" id="tab-colaterales" role="tabpanel" aria-labelledby="tab-colaterales-tab">
                            
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> 
                                <strong>Información de Colaterales:</strong> Registre las personas que pueden ser contactadas como referencias del inversionista.
                            </div>

                            {{-- Contenedor de Colaterales - Ancho Completo --}}
                            <div id="colaterales-container">
                                <div class="form-group colateral-item mb-4" data-colateral-index="0">
                                    <div class="card">
                                        <div class="card-header bg-light">
                                            <h5 class="mb-0 d-flex justify-content-between align-items-center">
                                                <span>
                                                    <i class="fas fa-user-friends"></i> Colateral #<span class="colateral-numero">1</span>
                                                </span>
                                                <button type="button" 
                                                        class="btn btn-danger btn-sm" 
                                                        onclick="eliminarColateral(this)">
                                                    <i class="fas fa-trash"></i> Eliminar
                                                </button>
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            {{-- Fila 1: Nombres y Apellidos --}}
                                            <div class="row">
                                                {{-- Nombres --}}
                                                <div class="col-md-6">
                                                    <label>Nombres <b>(*)</b></label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                        </div>
                                                        <input type="text" 
                                                               name="colateral_nombres[]" 
                                                               class="form-control colateral-nombres-input @error('colateral_nombres.0') is-invalid @enderror"
                                                               placeholder="Nombres"
                                                               maxlength="100"
                                                               value="{{ old('colateral_nombres.0') }}"
                                                               data-colateral-index="0">
                                                    </div>
                                                    @error('colateral_nombres.0')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>

                                                {{-- Apellidos --}}
                                                <div class="col-md-6">
                                                    <label>Apellidos</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                        </div>
                                                        <input type="text" 
                                                               name="colateral_apellidos[]" 
                                                               class="form-control colateral-apellidos-input"
                                                               placeholder="Apellidos"
                                                               maxlength="100"
                                                               value="{{ old('colateral_apellidos.0') }}"
                                                               data-colateral-index="0">
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Fila 2: Email y Teléfono --}}
                                            <div class="row mt-2">
                                                {{-- Email --}}
                                                <div class="col-md-6">
                                                    <label>Email</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                                        </div>
                                                        <input type="email" 
                                                               name="colateral_email[]" 
                                                               class="form-control colateral-email-input"
                                                               placeholder="correo@ejemplo.com"
                                                               maxlength="150"
                                                               value="{{ old('colateral_email.0') }}"
                                                               data-colateral-index="0">
                                                    </div>
                                                </div>

                                                {{-- Teléfono --}}
                                                <div class="col-md-6">
                                                    <label>Teléfono</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                                        </div>
                                                        <input type="text" 
                                                               name="colateral_telefono[]" 
                                                               class="form-control colateral-telefono-input"
                                                               placeholder="999999999"
                                                               maxlength="15"
                                                               value="{{ old('colateral_telefono.0') }}"
                                                               data-colateral-index="0"
                                                               oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Fila 3: Relación --}}
                                            <div class="row mt-2">
                                                {{-- Relación --}}
                                                <div class="col-12">
                                                    <label>Relación <b>(*)</b></label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i class="fas fa-link"></i></span>
                                                        </div>
                                                        <input type="text" 
                                                               name="colateral_relacion[]" 
                                                               class="form-control colateral-relacion-input @error('colateral_relacion.0') is-invalid @enderror"
                                                               placeholder="Ej: Familiar, Amigo, Socio..."
                                                               maxlength="50"
                                                               value="{{ old('colateral_relacion.0') }}"
                                                               data-colateral-index="0">
                                                    </div>
                                                    @error('colateral_relacion.0')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button type="button" class="btn btn-primary btn-sm" onclick="agregarColateral()">
                                <i class="fas fa-plus"></i> Agregar otro colateral
                            </button>
                            <small class="text-muted ml-2">
                                <i class="fas fa-info-circle"></i> Máximo 10 colaterales
                            </small>

                        </div>


                        {{-- ===== TAB 2: ARCHIVOS RELACIONADOS ===== --}}
                        <div class="tab-pane fade" id="tab-archivos" role="tabpanel" aria-labelledby="tab-archivos-tab">
                            <div class="form-group">
                                <label for="archivos">Archivos Relacionados</label>
                                
                                {{-- Botón personalizado para subir --}}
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
                                
                                {{-- Preview de archivos --}}
                                <div id="preview-archivos" class="row mt-3"></div>
                            </div>
                        </div>

                    </div> {{-- /tab-content --}}
                </div> {{-- /card-body --}}

                <div class="card-footer text-center">
                    <button type="submit" class="btn btn-primary">Enviar</button>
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
</style>
@endpush

@push('js')
<script>

/* ============================================================
   GESTIÓN DE CUENTAS ADICIONALES CON BANCO
   ============================================================ */

let cuentaCounter = 1;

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

// Agregar nueva cuenta
function agregarCuenta() {
    cuentaCounter++;
    const container = document.getElementById('cuentas-container');
    
    const nuevaCuenta = `
        <div class="form-group cuenta-item mb-4" data-cuenta-index="${cuentaCounter}">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0 d-flex justify-content-between align-items-center">
                        <span>
                            <i class="fas fa-credit-card"></i> Cuenta Adicional #<span class="cuenta-numero">${cuentaCounter + 1}</span>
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
                                       data-cuenta-index="${cuentaCounter}"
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
                                       data-cuenta-index="${cuentaCounter}"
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
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', nuevaCuenta);
    actualizarNumeracionCuentas();
}

// Eliminar cuenta
function eliminarCuenta(button) {
    const cuentaItem = button.closest('.cuenta-item');
    const totalCuentas = document.querySelectorAll('.cuenta-item').length;
    
    /*
    if (totalCuentas <= 1) {
        alert('Debe mantener al menos una cuenta');
        return;
    }
    
    if (confirm('¿Está seguro de eliminar esta cuenta?')) {
        cuentaItem.remove();
        actualizarNumeracionCuentas();
    }
    */
    if (totalCuentas <= 1) {
        Swal.fire({
            icon: 'warning',
            title: 'No se puede eliminar',
            text: 'Debe mantener al menos una cuenta.',
            confirmButtonColor: '#3085d6'
        });
        return;
    }
    
    Swal.fire({
        title: '¿Eliminar esta cuenta?',
        text: 'Esta acción no se puede deshacer',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            const cuentaItem = button.closest('.cuenta-item');
            
            cuentaItem.style.transition = 'opacity 0.3s';
            cuentaItem.style.opacity = '0';
            
            setTimeout(() => {
                cuentaItem.remove();
                actualizarNumeracionCuentas();
            }, 300);
            
            Swal.fire({
                icon: 'success',
                title: 'Eliminado',
                text: 'La cuenta ha sido eliminada',
                timer: 2000,
                showConfirmButton: false
            });
        }
    });

}

// Actualizar numeración de cuentas
function actualizarNumeracionCuentas() {
    const cuentas = document.querySelectorAll('.cuenta-item');
    cuentas.forEach((cuenta, index) => {
        const numeroSpan = cuenta.querySelector('.cuenta-numero');
        if (numeroSpan) {
            numeroSpan.textContent = index + 1;
        }
    });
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

// Identificar banco por CCI al hacer clic en el botón
function identificarBancoPorCCI(button) {
    const cuentaItem = button.closest('.cuenta-item');
    const input = cuentaItem.querySelector('.nro-cuenta-input');
    const bancoInput = cuentaItem.querySelector('.banco-nombre-input');
    const valor = input.value.trim();
    
    if (!valor) {
        alert('Ingrese un número de cuenta o CCI');
        return;
    }
    
    if (valor.length !== 20) {
        alert('Para identificación automática, ingrese un CCI de 20 dígitos');
        return;
    }
    
    const codigoBanco = valor.substring(0, 3);
    
    if (codigosBancos[codigoBanco]) {
        const nombreBanco = codigosBancos[codigoBanco];
        
        // Autocompletar el campo de banco
        bancoInput.value = nombreBanco;
        
        alert('Banco identificado: ' + nombreBanco);
    } else {
        alert('No se pudo identificar el banco con el código: ' + codigoBanco);
    }
}

/* ============================================================
   GESTIÓN DE COLATERALES DINÁMICOS (ANCHO COMPLETO)
   ============================================================ */

let contadorColaterales = 1;
const MAX_COLATERALES = 10;

function agregarColateral() {
    const container = document.getElementById('colaterales-container');
    const colateralesActuales = container.querySelectorAll('.colateral-item').length;
    
    if (colateralesActuales >= MAX_COLATERALES) {
        Swal.fire({
            icon: 'warning',
            title: 'Límite alcanzado',
            text: `Solo puedes agregar hasta ${MAX_COLATERALES} colaterales.`,
            confirmButtonColor: '#3085d6'
        });
        return;
    }
    
    contadorColaterales++;
    
    // Crear el contenido del colateral (sin wrapper col-md-6)
    const nuevoColateral = document.createElement('div');
    nuevoColateral.classList.add('form-group', 'colateral-item', 'mb-4');
    nuevoColateral.setAttribute('data-colateral-index', contadorColaterales);
    nuevoColateral.style.animation = 'slideIn 0.3s ease-out';
    
    nuevoColateral.innerHTML = `
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0 d-flex justify-content-between align-items-center">
                    <span>
                        <i class="fas fa-user-friends"></i> Colateral #<span class="colateral-numero">${contadorColaterales + 1}</span>
                    </span>
                    <button type="button" 
                            class="btn btn-danger btn-sm" 
                            onclick="eliminarColateral(this)">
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
                                   class="form-control colateral-nombres-input"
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
                                   class="form-control colateral-apellidos-input"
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
                                   class="form-control colateral-email-input"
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
                                   class="form-control colateral-telefono-input"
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
                                   class="form-control colateral-relacion-input"
                                   placeholder="Ej: Familiar, Amigo, Socio..."
                                   maxlength="50"
                                   data-colateral-index="${contadorColaterales}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Agregar directamente al container (sin wrapper)
    container.appendChild(nuevoColateral);
    
    actualizarNumeracionColaterales();
    
    // Notificación
/*     const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 2000,
        timerProgressBar: true,
    });
    
    Toast.fire({
        icon: 'success',
        title: 'Colateral agregado'
    }); 
*/

}

function eliminarColateral(btn) {
    const container = document.getElementById('colaterales-container');
    const colateralesActuales = container.querySelectorAll('.colateral-item').length;
    
    if (colateralesActuales <= 1) {
        Swal.fire({
            icon: 'warning',
            title: 'No se puede eliminar',
            text: 'Debe mantener al menos un colateral.',
            confirmButtonColor: '#3085d6'
        });
        return;
    }
    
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
            
            Swal.fire({
                icon: 'success',
                title: 'Eliminado',
                text: 'El colateral ha sido eliminado',
                timer: 2000,
                showConfirmButton: false
            });
        }
    });
}

function actualizarNumeracionColaterales() {
    const colaterales = document.querySelectorAll('#colaterales-container .colateral-item');
    colaterales.forEach((colateral, index) => {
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
        col.className = 'col-md-2 col-sm-4 col-6 mb-3'; // Más columnas = más pequeño
        
        // Si es imagen, mostrar preview
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                col.innerHTML = `
                    <div class="card preview-card-small h-100">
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
            // Si es PDF u otro
            const icon = file.type === 'application/pdf' ? 'fa-file-pdf text-danger' : 'fa-file text-secondary';
            col.innerHTML = `
                <div class="card preview-card-small h-100">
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
</script>
@endpush
