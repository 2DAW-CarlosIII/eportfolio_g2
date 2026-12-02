
<x-layout :titulo="'Modificar módulo formativo ' . $id">
    <form method="POST" action="{{ route('modulos-formativos.update', $id) }}" class="formulario">
        @csrf
        @method('PUT')

        <div class="formulario-cabecera">
            <span class="formulario-icono"><i class="bi bi-pencil-square" aria-hidden="true"></i></span>
            <div>
                <p class="formulario-titulo">Editar el módulo formativo</p>
                <p class="formulario-subtitulo">Cambia los datos que necesites y guarda los cambios.</p>
            </div>
        </div>

        @include('components.form', ['moduloFormativo' => $moduloFormativo, 'centroPorDefecto' => null, 'textoBoton' => 'Modificar módulo formativo'])
    </form>
</x-layout>
