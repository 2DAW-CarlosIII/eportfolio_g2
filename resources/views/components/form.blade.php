
@php($valor = fn ($campo, $defecto = '') => old($campo, $moduloFormativo[$campo] ?? $defecto))

<div class="formulario-cuerpo">
    <div>
        <label for="codigo_ciclo" class="campo-etiqueta">Ciclo formativo</label>
        <div class="campo-caja">
            <i class="bi bi-mortarboard campo-icono" aria-hidden="true"></i>
            <input id="codigo_ciclo" name="codigo_ciclo" type="text"
                value="{{ $valor('codigo_ciclo') }}"
                @class(['campo-control', 'border-red-500' => $errors->has('codigo_ciclo')])>
        </div>
        @error('codigo_ciclo')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="nombre" class="campo-etiqueta">Nombre</label>
        <div class="campo-caja">
            <i class="bi bi-type campo-icono" aria-hidden="true"></i>
            <input id="nombre" name="nombre" type="text"
                value="{{ $valor('nombre') }}"
                @class(['campo-control', 'border-red-500' => $errors->has('nombre')])>
        </div>
        @error('nombre')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="codigo" class="campo-etiqueta">Código</label>
        <div class="campo-caja">
            <i class="bi bi-hash campo-icono" aria-hidden="true"></i>
            <input id="codigo" name="codigo" type="text"
                value="{{ $valor('codigo') }}"
                @class(['campo-control', 'border-red-500' => $errors->has('codigo')])>
        </div>
        @error('codigo')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="horas_totales" class="campo-etiqueta">Horas totales</label>
        <div class="campo-caja">
            <i class="bi bi-clock campo-icono" aria-hidden="true"></i>
            <input id="horas_totales" name="horas_totales" type="number"
                value="{{ $valor('horas_totales') }}"
                @class(['campo-control', 'border-red-500' => $errors->has('horas_totales')])>
        </div>
        @error('horas_totales')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="curso_escolar" class="campo-etiqueta">Curso</label>
        <div class="campo-caja">
            <i class="bi bi-calendar3 campo-icono" aria-hidden="true"></i>
            <select id="curso_escolar" name="curso_escolar"
                @class(['campo-control', 'border-red-500' => $errors->has('curso_escolar')])>
                <option value="" @selected($valor('curso_escolar') === '')></option>
                <option value="PRIMERO" @selected($valor('curso_escolar') === 'PRIMERO')>PRIMERO</option>
                <option value="SEGUNDO" @selected($valor('curso_escolar') === 'SEGUNDO')>SEGUNDO</option>
            </select>
            <i class="bi bi-chevron-down campo-flecha" aria-hidden="true"></i>
        </div>
        @error('curso_escolar')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="centro" class="campo-etiqueta">Centro</label>
        <div class="campo-caja">
            <i class="bi bi-building campo-icono" aria-hidden="true"></i>
            <input id="centro" name="centro" type="text"
                value="{{ $valor('centro', $centroPorDefecto ?? '') }}"
                @class(['campo-control', 'border-red-500' => $errors->has('centro')])>
        </div>
        @error('centro')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="descripcion" class="campo-etiqueta">Descripción</label>
        <div class="campo-caja campo-caja-texto">
            <i class="bi bi-card-text campo-icono" aria-hidden="true"></i>
            <textarea id="descripcion" name="descripcion" rows="4"
                @class(['campo-control', 'border-red-500' => $errors->has('descripcion')])>{{ $valor('descripcion') }}</textarea>
        </div>
        @error('descripcion')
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
