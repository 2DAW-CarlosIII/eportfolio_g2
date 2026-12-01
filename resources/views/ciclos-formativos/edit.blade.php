@props(['messages', 'cicloFormativo', 'id'])
<x-layout :titulo="'Modificar ciclo formativo ' . $id">
        <form action="{{ route('ciclos-formativos.update', $id) }}" method="POST">
    @csrf
    @method('PUT')
        <div>
            <label for="codigo_familia" class="block font-semibold">Código de familia</label>
            <input type="text" name="codigo_familia" id="codigo_familia" value="{{ old('codigo_familia', $cicloFormativo['codigo_familia']) }}"
                @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('codigo_familia')])>
            @error('codigo_familia')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="grado" class="block font-semibold">Grado</label>
            <select name="grado" id="grado" @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('grado')])>
                <option value="">Seleccione un grado</option>
                <option value="basico" {{ old('grado', $cicloFormativo['grado']) === 'basico' ? 'selected' : '' }}>Básico</option>
                <option value="medio" {{ old('grado', $cicloFormativo['grado']) === 'medio' ? 'selected' : '' }}>Medio</option>
                <option value="superior" {{ old('grado', $cicloFormativo['grado']) === 'superior' ? 'selected' : '' }}>Superior</option>
            </select>
            @error('grado')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="codigo" class="block font-semibold">Código</label>
            <input type="text" name="codigo" id="codigo" value="{{ old('codigo', $cicloFormativo['codigo']) }}"
                @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('codigo')])>
            @error('codigo')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="nombre" class="block font-semibold">Nombre</label>
            <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $cicloFormativo['nombre']) }}"
                @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('nombre')])>
            @error('nombre')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="descripcion" class="block font-semibold">Descripción</label>
            <textarea name="descripcion" id="descripcion" 
                @class(['mt-1 w-full rounded border p-2', 'border-red-500' => $errors->has('descripcion')])>{{ old('descripcion', $cicloFormativo['descripcion']) }}</textarea>
            @error('descripcion')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        
        <div class="flex gap-3 pt-2">
            <button type="submit" class="rounded font-bold py-2 px-6 md:text-base bg-orange-500 border border-orange-500 text-white hover:bg-orange-600">Modificar ciclo formativo</button>
            <x-bookme.boton :href="route('ciclos-formativos.index')">
                Volver al listado
            </x-bookme.boton>
        </div>
    </form>
</x-layout>
