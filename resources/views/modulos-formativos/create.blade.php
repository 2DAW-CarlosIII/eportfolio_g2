<x-layout titulo="Nuevo módulo formativo">
    <form method="POST" action="{{ route('modulos-formativos.store') }}" class="formulario">
        @csrf

        <div class="formulario-cabecera">
            <span class="formulario-icono"><i class="bi bi-book" aria-hidden="true"></i></span>
            <div>
                <p class="formulario-titulo">Datos del módulo formativo</p>
                <p class="formulario-subtitulo">Rellena los campos para registrar un nuevo módulo formativo.</p>
            </div>
        </div>

        @include('components.form', ['moduloFormativo' => [], 'centroPorDefecto' => config('eportfolio.centro'), 'textoBoton'  => 'Añadir módulo formativo'])
    </form>
</x-layout>
