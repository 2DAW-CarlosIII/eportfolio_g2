<form action="{{ route('familias-profesionales.store') }}" method="POST" class="formulario">
    @csrf

    <div class="formulario-cabecera">
        <span class="formulario-icono"><i class="bi bi-diagram-3" aria-hidden="true"></i></span>
        <div>
            <p class="formulario-titulo">Datos de la familia profesional</p>
            <p class="formulario-subtitulo">Rellena los campos para registrar una nueva familia profesional.</p>
        </div>
    </div>

    <div class="formulario-cuerpo">
        <div>
            <label for="codigo" class="campo-etiqueta">Código</label>
            <div class="campo-caja">
                <i class="bi bi-hash campo-icono" aria-hidden="true"></i>
                <input type="text" name="codigo" id="codigo" value="{{ old('codigo') }}"
                    @class(['campo-control', 'border-red-500' => $errors->has('codigo')])>
            </div>
            @error('codigo')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="nombre" class="campo-etiqueta">Nombre</label>
            <div class="campo-caja">
                <i class="bi bi-type campo-icono" aria-hidden="true"></i>
                <input type="text" name="nombre" id="nombre" value="{{ old('nombre') }}"
                    @class(['campo-control', 'border-red-500' => $errors->has('nombre')])>
            </div>
            @error('nombre')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="descripcion" class="campo-etiqueta">Descripción</label>
            <div class="campo-caja campo-caja-texto">
                <i class="bi bi-card-text campo-icono" aria-hidden="true"></i>
                <textarea name="descripcion" id="descripcion" rows="4"
                    @class(['campo-control', 'border-red-500' => $errors->has('descripcion')])>{{ old('descripcion') }}</textarea>
            </div>
            @error('descripcion')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="formulario-pie">
        <button type="submit" class="boton-primario">
            <i class="bi bi-check2-circle" aria-hidden="true"></i>
            Añadir familia profesional
        </button>
    </div>
</form>
