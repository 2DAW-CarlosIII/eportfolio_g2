@props(['id' => null,
    'evidencia' => [],
    'metodo' => 'POST',
    'textoBoton',
    'route',
    'titulo' => 'Evidencias',
    'subtitulo' => '',])
<form action="{{ $route }}" method="POST" class="formulario">
    @csrf
    @method('PUT')

    <div class="formulario-cabecera">
        <span class="formulario-icono"><i class="bi bi-pencil-square" aria-hidden="true"></i></span>
        <div>
            <p class="formulario-titulo">Editar la evidencia</p>
            <p class="formulario-subtitulo">Cambia los datos que necesites y guarda los cambios.</p>
        </div>
    </div>

    <div class="formulario-cuerpo">
        <div>
            <label for="estudiante_id" class="campo-etiqueta">Estudiante</label>
            <div class="campo-caja">
                <i class="bi bi-person-badge campo-icono" aria-hidden="true"></i>
                <input type="number" id="estudiante_id" name="estudiante_id" value="{{ old('estudiante_id', $evidencia['estudiante_id'] ?? '') }}" min="1"
                 @class(['campo-control', 'border-red-500' => $errors->has('estudiante_id')])>
            </div>
            @error('estudiante_id')
        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
        </div>

        <div>
            <label for="tarea_id" class="campo-etiqueta">Tarea</label>
            <div class="campo-caja">
                <i class="bi bi-list-check campo-icono" aria-hidden="true"></i>
                <input type="number" id="tarea_id" name="tarea_id" value="{{ old('tarea_id', $evidencia['tarea_id'] ?? '') }}" min="1"
                 @class(['campo-control', 'border-red-500' => $errors->has('tarea_id')])>
            </div>
            @error('tarea_id')
        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="url" class="campo-etiqueta">Dirección</label>
            <div class="campo-caja">
                <i class="bi bi-link-45deg campo-icono" aria-hidden="true"></i>
                <input type="url" id="url" name="url" value="{{ old('url', $evidencia['url'] ?? '') }}" placeholder="https://..."
                 @class(['campo-control', 'border-red-500' => $errors->has('url')])>
            </div>
            @error('url')
        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="descripcion" class="campo-etiqueta">Descripción</label>
            <div class="campo-caja campo-caja-texto">
                <i class="bi bi-card-text campo-icono" aria-hidden="true"></i>
                <textarea id="descripcion" name="descripcion" rows="4" @class(['campo-control', 'border-red-500' => $errors->has('descripcion')])>{{ old('descripcion', $evidencia['descripcion'] ?? '') }}</textarea>
            </div>
            @error('descripcion')
        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="estado_validacion" class="campo-etiqueta">Estado de validación</label>
            <div class="campo-caja">
                <i class="bi bi-patch-check campo-icono" aria-hidden="true"></i>
                <select id="estado_validacion" name="estado_validacion" @class(['campo-control', 'border-red-500' => $errors->has('estado_validacion')])>
                    <option value="pendiente">Pendiente</option>
                    <option value="validada">Validada</option>
                    <option value="rechazada">Rechazada</option>
                    <option value="asignada">Asignada</option>
                </select>
                <i class="bi bi-chevron-down campo-flecha" aria-hidden="true"></i>
            </div>
            @error('estado_validacion')
        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
        </div>
    </div>

    <div class="formulario-pie">
         <button type="submit" class="boton-primario">
            <i class="bi bi-check2-circle" aria-hidden="true"></i>
            {{ $textoBoton }}
        </button>
    </div>
</form>
