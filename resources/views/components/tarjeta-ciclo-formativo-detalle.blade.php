@props(['cicloFormativo', 'id', 'familiaProfesional'])

<div class="w-full max-w-2xl rounded-lg bg-white p-4 shadow">
    <div class="space-y-3 sm:col-span-2 border-2 border-black-200 rounded-lg p-4  ">
        <h2 class="text-2xl font-semibold">
            <a href="{{ route('ciclos-formativos.show', $id) }}"> {{ $cicloFormativo['nombre'] }}</a>
        </h2>
        <p><strong>Código</strong> {{ $cicloFormativo['codigo'] }}</p>
        <!--$familiaProfesional->codigo: Muestra el código de la familia profesional asociada al ciclo formativo-->
        <p><strong>Familia Profesional</strong> {{ $familiaProfesional->codigo }} - {{ $familiaProfesional->nombre }}</p>
        <div @class([
            'font-bold',
            'text-blue-700' => $cicloFormativo['grado'] === 'basico',
            'text-yellow-400' => $cicloFormativo['grado'] === 'medio',
            'text-orange-700' => $cicloFormativo['grado'] === 'superior',
        ])>{{ $cicloFormativo['grado'] }}</div>
        <p><strong>Descripción</strong> {{ $cicloFormativo['descripcion'] }}</p>

        <strong>Módulos asignados</strong>
        <ul class="grid gap-4 sm:grid-cols-2">
            @forelse ($cicloFormativo->modulos as $modulo)
                <li> {{ $modulo->nombre }}</li>
            @empty
                <li>No hay módulos asignados.</li>
            @endforelse
        </ul>

        <div class="flex gap-3 pt-2">
            @auth
                <x-bookme.boton primario :href="route('ciclos-formativos.edit', $id)">
                    Editar Ciclo Formativo
                </x-bookme.boton>
            @endauth

            <x-bookme.boton :href="route('ciclos-formativos.index')" alt>
                Volver al listado
            </x-bookme.boton>
        </div>
    </div>
</div>
