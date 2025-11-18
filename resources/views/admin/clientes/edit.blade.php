@extends('adminlte::page')

@section('content_header')
   <h4>Editar Empresario</h4>
@stop

@section('content')
<div class="row">
    <div class="col-md-10 offset-md-1">
        <div class="card card-outline card-success">
            <div class="card-header">
                <h3 class="card-title">Modificar Empresario</h3>
            </div>

            <form action="{{ url('admin/clientes', $cliente->id) }}" method="POST"  enctype="multipart/form-data">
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

                        {{-- ✅ TAB DE REFERENCIAS --}}
                        <li class="nav-item">
                            <a class="nav-link" id="tab-referencias-tab" data-toggle="tab" href="#tab-referencias" role="tab" aria-controls="tab-referencias" aria-selected="false">
                                <i class="fas fa-user-friends"></i> Datos de Referentes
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
                                            <input type="text" id="nro_documento" name="nro_documento" class="form-control" value="{{ $cliente->nro_documento }}" placeholder="Ingresa Número de documento">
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
                                            <input type="text" id="nombre" name="nombre" class="form-control" value="{{ $cliente->nombre }}" placeholder="Ingresa Nombres">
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
                                            <input type="text" id="apellido" name="apellido" class="form-control" value="{{ $cliente->apellido }}" placeholder="Ingresa Apellidos">
                                        </div>
                                        @error('apellido')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>


{{-- Teléfono y Teléfono de Referencia (2 columnas) --}}
<div class="row">

    {{-- Correo electrónico --}}
    <div class="col-md-4">
                    <div class="form-group">
                        <label for="email">Correo Electrónico</label><b> (*)</b>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            </div>
                            <input type="email" id="email" name="email" class="form-control" value="{{ $cliente->email }}" placeholder="Introduce tu correo">                                    
                        </div> 
                        @error('email')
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
                <input type="number" id="telefono" name="telefono" class="form-control" value="{{ $cliente->telefono }}"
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
                <input type="number" id="telefono_ref" name="telefono_ref" class="form-control" value="{{ $cliente->telefono_ref }}"
                       placeholder="Ingresa Teléfono de Referencia" >
            </div>
            @error('telefono_ref')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>

</div>


            {{-- Dirección --}}
        <div class="form-group">
            <label for="direccion">Dirección</label><b> (*)</b>
            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-street-view"></i></span>
                </div>
                <!--<input type="text" id="direccion" name="direccion" class="form-control" placeholder="Ingresa tu dirección">-->
                <textarea id="direccion" name="direccion" class="form-control" rows="2" placeholder="Ingresa tu dirección">{{ $cliente->direccion }}</textarea>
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
                    <input type="text" id="departamento" name="departamento" class="form-control" value="{{ $cliente->departamento }}" placeholder="Ingresa tu Departamento">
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
                    <input type="text" id="provincia" name="provincia" class="form-control" value="{{ $cliente->provincia }}" placeholder="Ingresa tu Provincia">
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
                    <input type="text" id="distrito" name="distrito" class="form-control" value="{{ $cliente->distrito }}" placeholder="Ingresa tu Distrito">
                </div>
                @error('distrito')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

    </div>

{{-- Ocupación e Ingreso Mensual (2 columnas) --}}
<div class="row">
    {{-- Ocupación --}}
    <div class="col-md-6">
        <div class="form-group">
            <label for="ocupacion">Ocupación</label><b> (*)</b>
            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="far fa-id-badge"></i></span>
                </div>
                <input type="text" id="ocupacion" name="ocupacion" class="form-control" value="{{ $cliente->ocupacion }}"
                       placeholder="Ingresa tu Ocupación" >
            </div>
            @error('ocupacion')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>

    {{-- Ingreso Mensual --}}
    <div class="col-md-6">
        <div class="form-group">
            <label for="ing_mensual">Ingreso Mensual</label><b> (*)</b>
            <div class="input-group mb-3">
                <input type="text" id="ing_mensual" name="ing_mensual" class="form-control" value="{{ $cliente->ing_mensual }}"
                placeholder="Ingresa tu Ingreso Mensual" >
                <div class="input-group-append">
                    <span class="input-group-text">.00</span>
                </div>
            </div>
            @error('ing_mensual')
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
                            <textarea id="comentarios" name="comentarios"  class="form-control" rows="2" placeholder="Ingresa Comentarios" >{{ $cliente->comentarios }}</textarea>
                        </div>
                        @error('comentarios')
                            <small style="color:red"> {{ $message }} </small>
                        @enderror
                    </div>

                        </div>

        {{-- ===== TAB 2: DATOS DE REFERENTES ===== --}}
        <div class="tab-pane fade" id="tab-referencias" role="tabpanel" aria-labelledby="tab-referencias-tab">
            
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> 
                <strong>Información de Referentes:</strong> Edite o agregue personas que pueden ser contactadas como referencias del empresario.
            </div>

            {{-- ========== REFERENCIAS EXISTENTES ========== --}}
            @if($cliente->referencias && $cliente->referencias->count() > 0)
            <div class="card card-secondary mb-4">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-friends"></i> Referencias Existentes
                    </h3>
                </div>
                <div class="card-body">
                    @foreach($cliente->referencias as $index => $referencia)
                        <div class="form-group referencia-existente mb-4" id="referencia-existente-{{ $referencia->id }}">
                            <div class="card border-light">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0 d-flex justify-content-between align-items-center">
                                        <span>
                                            <i class="fas fa-user-friends"></i> Referencia #{{ $index + 1 }}
                                        </span>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" 
                                                    class="custom-control-input" 
                                                    id="eliminar-referencia-{{ $referencia->id }}"
                                                    name="referencias_eliminar[]" 
                                                    value="{{ $referencia->id }}"
                                                    onchange="marcarReferenciaEliminacion(this, 'referencia-existente-{{ $referencia->id }}')">
                                            <label class="custom-control-label text-danger"  style="font-size:16px;"
                                                    for="eliminar-referencia-{{ $referencia->id }}">
                                               <i class="fas fa-trash"></i> Eliminar
                                            </label>
                                        </div>
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <input type="hidden" name="referencias_existentes_id[]" value="{{ $referencia->id }}">
                                    
                                    {{-- Fila 1: Nombres y Apellidos --}}
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label>Nombres <b>(*)</b></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                </div>
                                                <input type="text" 
                                                        name="referencias_existentes_nombres[]" 
                                                        class="form-control"
                                                        value="{{ $referencia->nombres }}"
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
                                                        name="referencias_existentes_apellidos[]" 
                                                        class="form-control"
                                                        value="{{ $referencia->apellidos }}"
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
                                                        name="referencias_existentes_email[]" 
                                                        class="form-control"
                                                        value="{{ $referencia->email }}"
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
                                                        name="referencias_existentes_telefono[]" 
                                                        class="form-control"
                                                        value="{{ $referencia->telefono }}"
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
                                                        name="referencias_existentes_relacion[]" 
                                                        class="form-control"
                                                        value="{{ $referencia->relacion }}"
                                                        placeholder="Ej: Hermano, Amigo, Compañero de trabajo..."
                                                        maxlength="50">
                                            </div>
                                        </div>
                                    </div>

                                    <small class="text-muted d-block mt-2">
                                        <i class="fas fa-calendar"></i> 
                                        Registrado: {{ $referencia->created_at->format('d/m/Y H:i') }}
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
                No hay referencias registradas actualmente
            </div>
            @endif

            {{-- ========== AGREGAR NUEVAS REFERENCIAS ========== --}}
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-plus-circle"></i> Agregar Nuevas Referencias
                    </h3>
                </div>
                <div class="card-body">
                    <div id="referencias-container"></div>

                    <button type="button" class="btn btn-primary btn-sm" onclick="agregarReferencia()">
                        <i class="fas fa-plus"></i> Agregar nueva referencia
                    </button>

                    <small class="text-muted d-block mt-2">
                        <i class="fas fa-info-circle"></i> 
                        Máximo 10 referencias en total
                    </small>
                </div>
            </div>

        </div>                       


{{-- ===== TAB 2: ARCHIVOS RELACIONADOS ===== --}}
<div class="tab-pane fade" id="tab-archivos" role="tabpanel" aria-labelledby="tab-archivos-tab">
    
    {{-- ARCHIVOS EXISTENTES --}}
    @if($cliente->archivos->count() > 0)
        <div class="mb-4">
            <label>Archivos Actuales ({{ $cliente->archivos->count() }})</label>
            <div class="row mt-2">
                @foreach($cliente->archivos as $archivo)
                    @php
                        $extension = pathinfo($archivo->nombre, PATHINFO_EXTENSION);
                        $isImage = in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif']);
                        $isPdf = strtolower($extension) === 'pdf';
                    @endphp
                    
                    <div class="col-md-2 col-sm-4 col-6 mb-3" id="archivo-{{ $archivo->id }}">
                        <div class="card h-100 shadow-sm">
                            @if($isImage)
                                <img src="{{ asset('storage/' . $archivo->ruta) }}" 
                                     class="card-img-top" 
                                     style="height: 100px; object-fit: cover; cursor: pointer;"
                                     alt="{{ $archivo->nombre }}"
                                     onclick="verImagenGrande(this.src)">
                            @else
                                <div class="card-body text-center p-2" style="background: #f8f9fa; min-height: 100px; display: flex; align-items: center; justify-content: center;">
                                    @if($isPdf)
                                        <i class="fas fa-file-pdf text-danger" style="font-size: 2.5rem;"></i>
                                    @elseif(in_array(strtolower($extension), ['doc', 'docx']))
                                        <i class="fas fa-file-word text-primary" style="font-size: 2.5rem;"></i>
                                    @elseif(in_array(strtolower($extension), ['xls', 'xlsx']))
                                        <i class="fas fa-file-excel text-success" style="font-size: 2.5rem;"></i>
                                    @else
                                        <i class="fas fa-file text-secondary" style="font-size: 2.5rem;"></i>
                                    @endif
                                </div>
                            @endif
                            
                            <div class="card-body p-2">
                                <p class="mb-1 text-truncate" style="font-size: 0.75rem;" title="{{ $archivo->nombre }}">
                                    <strong>{{ $archivo->nombre }}</strong>
                                </p>
                                <p class="mb-0 text-muted" style="font-size: 0.7rem;">
                                    <i class="fas fa-hdd"></i> {{ $archivo->tamanio }}
                                </p>
                            </div>
                            
                            <div class="card-footer p-1 text-center bg-light">
                                <a href="{{ asset('storage/' . $archivo->ruta) }}" 
                                   target="_blank" 
                                   class="btn btn-xs btn-primary"
                                   style="font-size: 0.7rem; padding: 0.25rem 0.5rem;"
                                   title="Ver">
                                    <i class="fas fa-eye"></i>
                                </a>
                                
                                <button type="button" 
                                        onclick="eliminarArchivo({{ $archivo->id }})"
                                        class="btn btn-xs btn-danger"
                                        style="font-size: 0.7rem; padding: 0.25rem 0.5rem;"
                                        title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <hr>
    @endif
    
    {{-- AGREGAR NUEVOS ARCHIVOS --}}
    <div class="form-group">
        <label for="archivos">Agregar Nuevos Archivos</label>
        
        <div class="text-center p-4 border rounded" 
            style="background: #f8f9fa; cursor: pointer;"
            onclick="document.getElementById('archivos').click()">
            <i class="fas fa-cloud-upload-alt fa-3x text-success mb-2"></i>
            <p class="mb-0">Haz clic aquí para seleccionar archivos nuevos</p>
            <small class="text-muted">JPG, PNG, PDF (máx. 5MB cada uno)</small>
        </div>
        
        <input type="file" 
            class="d-none" 
            id="archivos" 
            name="archivos[]" 
            multiple
            accept=".jpg,.jpeg,.png,.pdf"
            onchange="mostrarArchivosConPreview(this)">
        
        {{-- Preview de nuevos archivos --}}
        <div id="preview-archivos" class="row mt-3"></div>
    </div>
</div>

{{-- Modal para ver imágenes grandes --}}
<div id="modalImagen" style="display:none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.9); z-index: 9999; cursor: pointer;" onclick="cerrarModal()">
    <div style="display: flex; align-items: center; justify-content: center; height: 100%; padding: 20px;">
        <img id="imagenGrande" src="" style="max-width: 90%; max-height: 90%; border-radius: 8px;">
    </div>
    <button onclick="cerrarModal()" style="position: absolute; top: 20px; right: 20px; background: white; border: none; border-radius: 50%; width: 40px; height: 40px; font-size: 20px; cursor: pointer;">
        ×
    </button>
</div>


                    </div> {{-- /tab-content --}}
                </div> {{-- /card-body --}}

                <div class="card-footer text-center">
                    <button type="submit" class="btn btn-success">Modificar</button>
                    <a href="{{ url('/admin/clientes') }}" class="btn btn-secondary">Cancelar</a>
                </div>

            </form>
        </div>
    </div>
</div>
@stop


@push('css')
<style>

/* ============================================================
   ESTILOS PARA REFERENCIAS
   ============================================================ */

.referencia-existente .card {
    transition: all 0.3s ease;
}

.referencia-existente .card:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.marcado-eliminar {
    opacity: 0.6;
    background-color: #fee !important;
    border: 2px solid #dc3545 !important;
}

.marcado-eliminar input {
    background-color: #fff3cd !important;
}

.referencia-item {
    position: relative;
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

/* ============================================================
   ESTILOS GENERALES
   ============================================================ */

.card {
    transition: transform 0.2s;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.no-click {
    pointer-events: none;
    cursor: default;
    padding: 1%;
}


</style>
@endpush

@push('js')
<script>

/* ============================================================
   VARIABLES GLOBALES
   ============================================================ */
const MAX_REFERENCIAS = 10;
let contadorReferencias = 0;

/* ============================================================
   FUNCIONES PARA MANEJAR REFERENCIAS
   ============================================================ */

function agregarReferencia() {
    const container = document.getElementById('referencias-container');
    const referenciasExistentes = document.querySelectorAll('.referencia-existente').length;
    const referenciasNuevas = container.querySelectorAll('.referencia-item').length;
    const totalReferencias = referenciasExistentes + referenciasNuevas;
    
    if (totalReferencias >= MAX_REFERENCIAS) {
        Swal.fire({
            icon: 'warning',
            title: 'Límite alcanzado',
            text: `Solo puedes tener hasta ${MAX_REFERENCIAS} referencias en total.`,
            confirmButtonColor: '#3085d6'
        });
        return;
    }
    
    contadorReferencias++;
    
    const nuevaReferencia = document.createElement('div');
    nuevaReferencia.classList.add('form-group', 'referencia-item', 'mb-4');
    nuevaReferencia.setAttribute('data-referencia-index', contadorReferencias);
    nuevaReferencia.style.animation = 'slideIn 0.3s ease-out';
    
    nuevaReferencia.innerHTML = `
        <div class="card border-success">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0 d-flex justify-content-between align-items-center">
                    <span>
                        <i class="fas fa-user-plus"></i> Nueva Referencia #<span class="referencia-numero">${contadorReferencias}</span>
                    </span>
                    <button type="button" 
                            class="btn btn-danger btn-sm" 
                            onclick="eliminarReferenciaNueva(this)">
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
                                   name="referencia_nombres[]" 
                                   class="form-control"
                                   placeholder="Nombres"
                                   maxlength="100"
                                   data-referencia-index="${contadorReferencias}">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label>Apellidos</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <input type="text" 
                                   name="referencia_apellidos[]" 
                                   class="form-control"
                                   placeholder="Apellidos"
                                   maxlength="100"
                                   data-referencia-index="${contadorReferencias}">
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
                                   name="referencia_email[]" 
                                   class="form-control"
                                   placeholder="correo@ejemplo.com"
                                   maxlength="150"
                                   data-referencia-index="${contadorReferencias}">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label>Teléfono</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                            </div>
                            <input type="text" 
                                   name="referencia_telefono[]" 
                                   class="form-control"
                                   placeholder="999999999"
                                   maxlength="15"
                                   data-referencia-index="${contadorReferencias}"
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
                                   name="referencia_relacion[]" 
                                   class="form-control"
                                   placeholder="Ej: Hermano, Amigo, Compañero de trabajo..."
                                   maxlength="50"
                                   data-referencia-index="${contadorReferencias}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    container.appendChild(nuevaReferencia);
    
    actualizarNumeracionReferencias();
}

function eliminarReferenciaNueva(btn) {
    Swal.fire({
        title: '¿Eliminar esta referencia?',
        text: 'Esta acción no se puede deshacer',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            const referenciaItem = btn.closest('.referencia-item');
            
            referenciaItem.style.transition = 'opacity 0.3s';
            referenciaItem.style.opacity = '0';
            
            setTimeout(() => {
                referenciaItem.remove();
                actualizarNumeracionReferencias();
            }, 300);
        }
    });
}

function marcarReferenciaEliminacion(checkbox, cardId) {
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

function actualizarNumeracionReferencias() {
    const referenciasNuevas = document.querySelectorAll('#referencias-container .referencia-item');
    referenciasNuevas.forEach((referencia, index) => {
        const numeroSpan = referencia.querySelector('.referencia-numero');
        if (numeroSpan) {
            numeroSpan.textContent = index + 1;
        }
    });
}


// =========================================
// Funciones para Archivos
// =========================================

// Mostrar preview de archivos nuevos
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
        
        // Si es imagen, mostrar preview
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                col.innerHTML = `
                    <div class="card h-100 border-success">
                        <div class="badge badge-success" style="position: absolute; top: 5px; right: 5px; z-index: 1;">NUEVO</div>
                        <img src="${e.target.result}" class="card-img-top" style="height: 100px; object-fit: cover;">
                        <div class="card-body p-2">
                            <p class="mb-1 text-truncate" style="font-size: 0.75rem;" title="${file.name}">${file.name}</p>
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
                <div class="card h-100 border-success">
                    <div class="badge badge-success" style="position: absolute; top: 5px; right: 5px; z-index: 1;">NUEVO</div>
                    <div class="card-body text-center p-2">
                        <i class="fas ${icon}" style="font-size: 2.5rem;"></i>
                        <p class="mb-1 text-truncate mt-2" style="font-size: 0.75rem;" title="${file.name}">${file.name}</p>
                        <p class="mb-0 text-muted" style="font-size: 0.7rem;">${size} MB</p>
                    </div>
                </div>
            `;
        }
        
        preview.appendChild(col);
    }
}

// Eliminar archivo existente
function eliminarArchivo(archivoId) {
    if (!confirm('¿Estás seguro de eliminar este archivo?')) {
        return;
    }
    
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    fetch(`/admin/clientes/archivos/${archivoId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': token,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Eliminar visualmente el archivo
            const elemento = document.getElementById(`archivo-${archivoId}`);
            if (elemento) {
                elemento.style.transition = 'opacity 0.3s';
                elemento.style.opacity = '0';
                setTimeout(() => elemento.remove(), 300);
            }
            
            // Mostrar mensaje
            mostrarAlerta('Archivo eliminado correctamente', 'success');
        } else {
            mostrarAlerta('Error al eliminar el archivo', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarAlerta('Error al eliminar el archivo', 'danger');
    });
}

// Ver imagen grande
function verImagenGrande(src) {
    document.getElementById('imagenGrande').src = src;
    document.getElementById('modalImagen').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

// Cerrar modal
function cerrarModal() {
    document.getElementById('modalImagen').style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Mostrar alerta temporal
function mostrarAlerta(mensaje, tipo) {
    const alerta = document.createElement('div');
    alerta.className = `alert alert-${tipo} alert-dismissible fade show`;
    alerta.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    alerta.innerHTML = `
        ${mensaje}
        <button type="button" class="close" onclick="this.parentElement.remove()">
            <span>&times;</span>
        </button>
    `;
    document.body.appendChild(alerta);
    
    setTimeout(() => alerta.remove(), 3000);
}

// Cerrar modal con ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        cerrarModal();
    }
});

// =========================================
// Validación antes de enviar el formulario
// =========================================
document.querySelector('form').addEventListener('submit', function(e) {
    // Validar que las referencias tengan datos completos
    const referencias = document.querySelectorAll('.referencia-card:not([style*="display: none"])');
    let validacion = true;
    let mensajeError = '';
    
    referencias.forEach((ref, index) => {
        // Solo validar referencias que no están marcadas para eliminar
        const botonValidar = ref.querySelector('button[disabled]');
        if (botonValidar) return; // Saltar referencias validadas para eliminar
        
        const inputs = ref.querySelectorAll('input[type="text"], input[type="email"]');
        inputs.forEach(input => {
            // Validar solo campos requeridos (nombres y relacion)
            if (input.name.includes('[nombres]') && !input.value.trim()) {
                validacion = false;
                mensajeError = 'El campo "Nombres" es obligatorio en todas las referencias';
            }
            if (input.name.includes('[relacion]') && !input.value.trim()) {
                validacion = false;
                mensajeError = 'El campo "Relación" es obligatorio en todas las referencias';
            }
        });
    });
    
    if (!validacion) {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Campos incompletos',
            text: mensajeError || 'Por favor completa todos los campos obligatorios de las referencias antes de guardar',
            confirmButtonText: 'Entendido'
        });
    }
});

</script>
@endpush