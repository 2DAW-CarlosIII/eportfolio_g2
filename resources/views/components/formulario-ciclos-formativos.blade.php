@props(['id' => null,
    'cicloFormativo' => [],
    'metodo' => 'POST',
    'textoBoton',
    'route',
    'titulo' => 'Ciclo formativo',
    'subtitulo' => '',])
<form action="{{ $route }}" method="POST" class="formulario">
    @csrf
    @method($metodo)

    <div class="formulario-cabecera">
        <span class="formulario-icono"><i class="bi bi-pencil-square" aria-hidden="true"></i></span>
        <div>
            <p class="formulario-titulo">{{ $titulo }}</p>
            <p class="formulario-subtitulo">{{ $subtitulo }}</p>
        </div>
    </div>

    <div class="formulario-cuerpo">
        <div>
            <label for="codigo_familia" class="campo-etiqueta">Código de familia</label>
            <div class="campo-caja">
                <i class="bi bi-diagram-3 campo-icono" aria-hidden="true"></i>
                <input type="text" name="codigo_familia" id="codigo_familia" value="{{ old('codigo_familia', $cicloFormativo['codigo_familia'] ?? null) }}"
                    @class(['campo-control', 'border-red-500' => $errors->has('codigo_familia')])>
            </div>
            @error('codigo_familia')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="grado" class="campo-etiqueta">Grado</label>
            <div class="campo-caja">
                <i class="bi bi-bar-chart-steps campo-icono" aria-hidden="true"></i>
                <select name="grado" id="grado" @class(['campo-control', 'border-red-500' => $errors->has('grado')])>
                    <option value="">Seleccione un grado</option>
                    <option value="basico" {{ old('grado', $cicloFormativo['grado'] ?? null) === 'basico' ? 'selected' : '' }}>Básico</option>
                    <option value="medio" {{ old('grado', $cicloFormativo['grado'] ?? null) === 'medio' ? 'selected' : '' }}>Medio</option>
                    <option value="superior" {{ old('grado', $cicloFormativo['grado'] ?? null) === 'superior' ? 'selected' : '' }}>Superior</option>
                </select>
                <i class="bi bi-chevron-down campo-flecha" aria-hidden="true"></i>
            </div>
            @error('grado')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="codigo" class="campo-etiqueta">Código</label>
            <div class="campo-caja">
                <i class="bi bi-hash campo-icono" aria-hidden="true"></i>
                <input type="text" name="codigo" id="codigo" value="{{ old('codigo', $cicloFormativo['codigo'] ?? null) }}"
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
                <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $cicloFormativo['nombre'] ?? null) }}"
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
                    @class(['campo-control', 'border-red-500' => $errors->has('descripcion')])>{{ old('descripcion', $cicloFormativo['descripcion'] ?? null) }}</textarea>
            </div>
            @error('descripcion')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="formulario-pie">
        <x-bookme.boton :href="route('modulos-formativos.index')">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            Volver al listado
        </x-bookme.boton>
         <button type="submit" class="boton-primario">
            <i class="bi bi-check2-circle" aria-hidden="true"></i>
                {{ $textoBoton }}
        </button>
    </div>
</form>
