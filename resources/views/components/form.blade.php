
@php($valor = fn ($campo, $defecto = '') => old($campo, $moduloFormativo[$campo] ?? $defecto))

<div>
    <label for="codigo_ciclo" class="block font-semibold">Ciclo formativo</label>
    <input id="codigo_ciclo" name="codigo_ciclo" type="text"
        value="{{ $valor('codigo_ciclo') }}"
        class="w-full rounded border p-2 @error('codigo_ciclo') border-red-500 bg-red-50 @enderror">

    @error('codigo_ciclo')
        <div class="mt-2 flex items-center gap-2 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700">
            <span class="font-bold">⚠</span>
            <span>{{ $message }}</span>
        </div>
    @enderror
</div>

<div>
    <label for="nombre" class="block font-semibold">Nombre</label>
    <input id="nombre" name="nombre" type="text"
        value="{{ $valor('nombre') }}"
        class="w-full rounded border p-2 @error('nombre') border-red-500 bg-red-50 @enderror">

    @error('nombre')
        <div class="mt-2 flex items-center gap-2 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700">
            <span class="font-bold">⚠</span>
            <span>{{ $message }}</span>
        </div>
    @enderror
</div>

<div>
    <label for="codigo" class="block font-semibold">Código</label>
    <input id="codigo" name="codigo" type="text"
        value="{{ $valor('codigo') }}"
        class="w-full rounded border p-2 @error('codigo') border-red-500 bg-red-50 @enderror">

    @error('codigo')
        <div class="mt-2 flex items-center gap-2 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700">
            <span class="font-bold">⚠</span>
            <span>{{ $message }}</span>
        </div>
    @enderror
</div>

<div>
    <label for="horas_totales" class="block font-semibold">Horas totales</label>
    <input id="horas_totales" name="horas_totales" type="number"
        value="{{ $valor('horas_totales') }}"
        class="w-full rounded border p-2 @error('horas_totales') border-red-500 bg-red-50 @enderror">

    @error('horas_totales')
        <div class="mt-2 flex items-center gap-2 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700">
            <span class="font-bold">⚠</span>
            <span>{{ $message }}</span>
        </div>
    @enderror
</div>

<div>
    <label for="curso_escolar" class="block font-semibold">Curso</label>
    <select id="curso_escolar" name="curso_escolar"
        class="w-full rounded border p-2 @error('curso_escolar') border-red-500 bg-red-50 @enderror">

        <option value="" @selected($valor('curso_escolar') === '')></option>
        <option value="PRIMERO" @selected($valor('curso_escolar') === 'PRIMERO')>PRIMERO</option>
        <option value="SEGUNDO" @selected($valor('curso_escolar') === 'SEGUNDO')>SEGUNDO</option>
    </select>

    @error('curso_escolar')
        <div class="mt-2 flex items-center gap-2 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700">
            <span class="font-bold">⚠</span>
            <span>{{ $message }}</span>
        </div>
    @enderror
</div>

<div>
    <label for="centro" class="block font-semibold">Centro</label>
    <input id="centro" name="centro" type="text"
        value="{{ $valor('centro', $centroPorDefecto ?? '') }}"
        class="w-full rounded border p-2 @error('centro') border-red-500 bg-red-50 @enderror">

    @error('centro')
        <div class="mt-2 flex items-center gap-2 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700">
            <span class="font-bold">⚠</span>
            <span>{{ $message }}</span>
        </div>
    @enderror
</div>

<div>
    <label for="descripcion" class="block font-semibold">Descripción</label>
    <textarea id="descripcion" name="descripcion"
        class="w-full rounded border p-2 @error('descripcion') border-red-500 bg-red-50 @enderror">{{ $valor('descripcion') }}</textarea>

    @error('descripcion')
        <div class="mt-2 flex items-center gap-2 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700">
            <span class="font-bold">⚠</span>
            <span>{{ $message }}</span>
        </div>
    @enderror
</div>

<button type="submit"
    class="rounded bg-orange-500 px-4 py-2 font-semibold text-white hover:bg-orange-600">
    {{ $textoBoton }}
</button>
