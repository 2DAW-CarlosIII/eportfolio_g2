@props(['id' => null,
    'moduloFormativo' => [],
    'metodo' => 'POST',
    'textoBoton',
    'route',
    'titulo' => 'Módulo formativo',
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
            <label for="codigo_ciclo" class="campo-etiqueta">Código del ciclo</label>
            <div class="campo-caja">
                <i class="bi bi-journal-code campo-icono" aria-hidden="true"></i>
                <input type="text" id="codigo_ciclo" name="codigo_ciclo" value="{{ old('codigo_ciclo', $moduloFormativo['codigo_ciclo'] ?? '') }}"
                    @class(['campo-control', 'border-red-500' => $errors->has('codigo_ciclo')])>
            </div>
            @error('codigo_ciclo')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="nombre" class="campo-etiqueta">Nombre</label>
            <div class="campo-caja">
                <i class="bi bi-person-badge campo-icono" aria-hidden="true"></i>
                <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $moduloFormativo['nombre']  ?? '') }}" min="1" class="campo-control"
                 @class(['border-red-500' => $errors->has('nombre')])>
            </div>
            @error('nombre')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="codigo" class="campo-etiqueta">Código</label>
            <div class="campo-caja">
                <i class="bi bi-list-check campo-icono" aria-hidden="true"></i>
                <input type="number" id="codigo" name="codigo" value="{{ old('codigo', $moduloFormativo['codigo']  ?? '') }}" min="1" class="campo-control"
                 @class(['border-red-500' => $errors->has('codigo')])>
            </div>
            @error('codigo')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="horas_totales" class="campo-etiqueta">Horas totales</label>
            <div class="campo-caja">
                <i class="bi bi-link-45deg campo-icono" aria-hidden="true"></i>
                <input type="number" id="horas_totales" name="horas_totales" value="{{ old('horas_totales', $moduloFormativo['horas_totales']  ?? '') }}" class="campo-control"
                 @class(['border-red-500' => $errors->has('horas_totales')])>
            </div>
            @error('horas_totales')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="curso_escolar" class="campo-etiqueta">Curso</label>
            <div class="campo-caja">
                <i class="bi bi-patch-check campo-icono" aria-hidden="true"></i>
                <select id="curso_escolar" name="curso_escolar" class="campo-control">
                    <option value="" {{ old('curso_escolar', $moduloFormativo['curso_escolar']  ?? '') === '' ? 'selected' : '' }}>Seleccione un curso</option>
                    <option value="PRIMERO" {{ old('curso_escolar', $moduloFormativo['curso_escolar']  ?? '') === 'PRIMERO' ? 'selected' : '' }}>PRIMERO</option>
                    <option value="SEGUNDO" {{ old('curso_escolar', $moduloFormativo['curso_escolar']  ?? '') === 'SEGUNDO' ? 'selected' : '' }}>SEGUNDO</option>
                </select>
                <i class="bi bi-chevron-down campo-flecha" aria-hidden="true"></i>
            </div>
            @error('curso_escolar')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="centro" class="campo-etiqueta">Centro</label>
            <div class="campo-caja campo-caja-texto">
                <i class="bi bi-card-text campo-icono" aria-hidden="true"></i>
                <input id="centro" name="centro" rows="4" class="campo-control" value="{{ old('centro', config('eportfolio.centro') ?? '') }}">
            </div>
            @error('centro')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="descripcion" class="campo-etiqueta">Descripción</label>
            <div class="campo-caja campo-caja-texto">
                <i class="bi bi-card-text campo-icono" aria-hidden="true"></i>
                <textarea id="descripcion" name="descripcion" rows="4" class="campo-control">{{ old('descripcion', $moduloFormativo['descripcion']  ?? '') }}</textarea>
            </div>
            @error('descripcion')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="formulario-pie">
        <x-bookme.boton :href="route('modulos-formativos.index')">
            Volver al listado
        </x-bookme.boton>
         <button type="submit" class="boton-primario">
            <i class="bi bi-check2-circle" aria-hidden="true"></i>
                {{ $textoBoton }}
        </button>
    </div>
</form>