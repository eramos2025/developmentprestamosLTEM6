    {{-- Card: Datos del Préstamo --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Datos del préstamo</h3>
                </div>

                <div class="card-body">
                    <div class="row">

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="tipo_prestamo_id">Tipo de Préstamo <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file-contract"></i></span>
                                    </div>
                                    <select name="tipo_prestamo_id" id="tipo_prestamo_id" class="form-control" required>
                                        <option value="">Seleccione tipo...</option>
                                        @foreach($metodo_calculo as $item)
                                            <option value="{{$item->value}}" >
                                                {{$item->value}} 
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('tipo_prestamo_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="frecuencia_pago">Tipo de Periodo <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file-contract"></i></span>
                                    </div>
                                    <select name="frecuencia_pago" id="frecuencia_pago" class="form-control" required>
                                        <option value="">Seleccione tipo...</option>
                                        @foreach($frecuencias as $item)
                                            <option value="{{$item->value}}" >
                                                {{$item->value}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('frecuencia_pago')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="fecha_prestamo">Fecha del Préstamo <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                    </div>
                                    <input type="date" class="form-control" name="fecha_prestamo" 
                                           id="fecha_prestamo" value="{{date('Y-m-d')}}" required>
                                </div>
                                @error('fecha_prestamo')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="monto_prestamo">Monto del Préstamo <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">S/</span>
                                    </div>
                                    <input type="number" step="0.01" class="form-control" name="monto_prestamo" 
                                           id="monto_prestamo" placeholder="0.00" required>
                                </div>
                                @error('monto_prestamo')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="nro_total_cuotas">Número de Cuotas <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-list-ol"></i></span>
                                    </div>
                                    <input type="number" class="form-control" name="nro_total_cuotas" 
                                           id="nro_total_cuotas" placeholder="Ej: 12" required>
                                </div>
                                @error('nro_total_cuotas')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="observaciones">Observaciones</label>
                                <textarea class="form-control" name="observaciones" id="observaciones" rows="2" 
                                          placeholder="Ingrese observaciones adicionales..."></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 text-center">
                            <button type="button" id="btn_calcular" class="btn btn-info btn-lg">
                                <i class="fas fa-calculator"></i> Calcular Préstamo
                            </button>
                        </div>
                    </div>

                    {{-- Resultado del Cálculo --}}
                    <div id="resultado_calculo" style="display: none;" class="mt-4">
                        <div class="alert alert-success">
                            <h5><i class="fas fa-check-circle"></i> Resumen del Préstamo</h5>
                            <hr>
                            <div class="row">
                                <div class="col-md-3">
                                    <strong>Cuota:</strong><br>
                                    <span id="display_cuota" class="h4 text-primary">S/ 0.00</span>
                                </div>
                                <div class="col-md-3">
                                    <strong>Frecuencia:</strong><br>
                                    <span id="display_frecuencia" class="h5">N/A</span>
                                </div>
                                <div class="col-md-3">
                                    <strong>Total Interés:</strong><br>
                                    <span id="display_interes" class="h5 text-warning">S/ 0.00</span>
                                </div>
                                <div class="col-md-3">
                                    <strong>Monto Total:</strong><br>
                                    <span id="display_total" class="h4 text-success">S/ 0.00</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>